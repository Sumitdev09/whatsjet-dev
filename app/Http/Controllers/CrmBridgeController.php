<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\CrmLeadSync;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

final class CrmBridgeController
{
    private function owner(): int
    {
        abort_unless(getUserAuthInfo('role_id') === 2 && getVendorId()
            && !session('loggedBySuperAdmin') && hasVendorAccess('manage_contacts', 'add_edit_contacts')
            && hasVendorAccess('manage_contacts', 'import_contacts'), 403);

        return (int) getVendorId();
    }

    public function show()
    {
        $id = $this->owner();
        $bridge = DB::table('crm_bridges')->where('vendor_id', $id)->first();
        $endpoint = rtrim(config('app.url'), '/').route('crm.leads.receive', ['workspace' => getVendorUid()], false);
        $prompt = str_replace('WHATSJET_WEBHOOK_URL', $endpoint, file_get_contents(resource_path('crm-master-prompt.txt')));
        $sources = CrmLeadSync::SOURCES;
        $allowed = vendorPlanDetails('api_access', 1, $id)['is_limit_available'];
        $usage = DB::table('contacts')->where('vendors__id', $id)->count();
        $limit = (int) vendorPlanDetails('contacts', $usage, $id)['plan_feature_limit'];
        return response()->view('contact.crm-sync', compact('bridge', 'endpoint', 'prompt', 'sources', 'allowed', 'usage', 'limit'))
            ->header('Cache-Control', 'no-store, private');
    }

    public function key(Request $request): JsonResponse
    {
        $id = $this->owner();
        $action = $request->input('action');
        if (!in_array($action, ['create', 'rotate', 'revoke'], true)) {
            return $this->reply(['error' => 'invalid_action'], 422);
        }
        if ($action !== 'revoke' && !vendorPlanDetails('api_access', 1, $id)['is_limit_available']) {
            return $this->reply(['error' => 'api_access_disabled'], 403);
        }
        return DB::transaction(function () use ($id, $action) {
            abort_unless(DB::table('vendors')->where('_id', $id)->where('status', 1)->lockForUpdate()->first(), 403);
            $existing = DB::table('crm_bridges')->where('vendor_id', $id)->lockForUpdate()->first();
            if (($action === 'create') === !empty($existing->token_hash)) {
                return $this->reply(['error' => 'refresh_settings'], 409);
            }
            $token = $action === 'revoke' ? null : 'wj_crm_'.bin2hex(random_bytes(32));
            DB::table('crm_bridges')->updateOrInsert(['vendor_id' => $id], [
                'key_changed_at' => now(),
                'token_hash' => $token ? hash('sha256', $token) : null,
            ]);
            return $this->reply(['token' => $token]);
        });
    }

    public function receive(Request $request, string $workspace, CrmLeadSync $sync): JsonResponse
    {
        $token = $request->bearerToken();
        $unauthorized = $this->reply(['error' => 'unauthorized'], 401);
        if (!is_string($token) || !preg_match('/^wj_crm_[a-f0-9]{64}$/D', $token)) {
            return $unauthorized;
        }
        try {
            $hash = hash('sha256', $token);
            $bridge = DB::table('crm_bridges as b')
                ->join('vendors as v', 'v._id', '=', 'b.vendor_id')
                ->where('v._uid', $workspace)->where('v.status', 1)
                ->select('b.vendor_id', 'b.token_hash')->first();
            if (!$bridge || !hash_equals((string) $bridge->token_hash, $hash)) {
                return $unauthorized;
            }
            if (!vendorPlanDetails('api_access', 1, $bridge->vendor_id)['is_limit_available']) {
                return $this->reply(['error' => 'api_access_disabled'], 403);
            }
            if (!$request->isJson()) {
                return $this->reply(['error' => 'json_required'], 415);
            }
            if (strlen($request->getContent()) > 8192) {
                return $this->reply(['error' => 'payload_too_large'], 413);
            }
            $input = json_decode($request->getContent(), true, 4);
            if (!is_array($input) || array_is_list($input)) {
                return $this->reply(['error' => 'invalid_json'], 400);
            }
            if ($input === ['test' => true]) {
                return $this->reply(['status' => 'connected']);
            }
            $lead = $sync->validate($input);
            if (isset($lead['error'])) {
                return $this->reply($lead, 422);
            }
            [$code, $body] = $sync->ingest((int) $bridge->vendor_id, $hash, $lead);
            return $this->reply($body, $code);
        } catch (Throwable $failure) {
            // Database exceptions can contain the entire payload. Never log bindings, tokens or PII.
            $reference = (string) Str::uuid();
            logger()->error('CRM lead transaction failed', [
                'reference' => $reference, 'type' => get_class($failure), 'code' => $failure->getCode(),
                'file' => basename($failure->getFile()), 'line' => $failure->getLine(),
            ]);
            return $this->reply(['error' => 'retry_later', 'reference' => $reference], 503);
        }
    }

    private function reply(array $data, int $status = 200): JsonResponse
    {
        return response()->json($data, $status)->header('Cache-Control', 'no-store, private');
    }
}
