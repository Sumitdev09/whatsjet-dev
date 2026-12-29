<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class CrmLeadSync
{
    public const SOURCES = ['meta' => 'Meta Lead Ads', 'website' => 'Website Form', 'crm' => 'CRM'];

    public function validate(array $input): array
    {
        if (array_diff(array_keys($input), ['event_id', 'source', 'name', 'phone'])) {
            return ['error' => 'unexpected_field'];
        }
        $event = $input['event_id'] ?? null;
        $source = $input['source'] ?? null;
        $phone = $input['phone'] ?? null;
        $name = $input['name'] ?? '';
        if (!is_string($event) || !preg_match('/^[a-zA-Z0-9][a-zA-Z0-9_.:-]{0,127}$/D', $event)) {
            return ['error' => 'invalid_event_id'];
        }
        if (!is_string($source) || !isset(self::SOURCES[$source])) {
            return ['error' => 'invalid_source'];
        }
        if (!is_string($phone) || !preg_match('/^\+[1-9][0-9]{7,14}$/D', $phone)) {
            return ['error' => 'invalid_phone'];
        }
        if (!is_string($name) || mb_strlen($name) > 150 || preg_match('/[\p{Cc}<>]/u', $name)) {
            return ['error' => 'invalid_name'];
        }
        $name = trim(preg_replace('/\s+/u', ' ', $name));
        if (preg_match('/^[=+@-]/u', $name)) {
            return ['error' => 'invalid_name'];
        }
        return ['event_id' => $event, 'source' => $source, 'name' => $name, 'phone' => substr($phone, 1)];
    }

    public function ingest(int $id, string $hash, array $lead): array
    {
        return DB::transaction(function () use ($id, $hash, $lead) {
            // Serialize concurrent deliveries and key changes within this workspace only.
            $vendor = DB::table('vendors')->where('_id', $id)->where('status', 1)->lockForUpdate()->first();
            $bridge = DB::table('crm_bridges')->where('vendor_id', $id)->lockForUpdate()->first();
            if (!$vendor || !$bridge || !hash_equals((string) $bridge->token_hash, $hash)
                || !DB::table('users')->where(['vendors__id' => $id, 'user_roles__id' => 2, 'status' => 1])->exists()) {
                return [401, ['error' => 'unauthorized']];
            }
            // Keyed digests avoid storing a second copy of the lead or CRM identifiers.
            $secret = config('app.key');
            $key = ['vendor_id' => $id, 'event_digest' => hash_hmac('sha256', $id.':'.$lead['event_id'], $secret)];
            $payload = hash_hmac('sha256', json_encode($lead, JSON_THROW_ON_ERROR), $secret);
            $receipts = DB::table('crm_receipts')->where('vendor_id', $id);
            (clone $receipts)->where('received_at', '<', now()->subDays(30))->delete();
            $prior = $receipts->where($key)->first();
            if ($prior) {
                return hash_equals($prior->payload_digest, $payload)
                    ? [200, ['status' => 'duplicate']] : [409, ['error' => 'event_conflict']];
            }

            $phone = $lead['phone'];
            $contacts = DB::table('contacts')->where('vendors__id', $id);
            $existing = (clone $contacts)->whereIn('wa_id', [$phone, '+'.$phone, '00'.$phone])
                ->orderBy('_id')->lockForUpdate()->first();
            [$first, $last] = array_pad(explode(' ', $lead['name'], 2), 2, null);
            $fields = ['first_name' => $first === '' ? null : $first, 'last_name' => $last];
            if (!$existing) {
                $count = $contacts->count();
                $plan = vendorPlanDetails('contacts', $count, $id);
                $limit = (int) $plan['plan_feature_limit'];
                if (!$plan['is_limit_available'] || ($limit >= 0 && $count >= $limit)) {
                    return [403, ['error' => 'contact_limit']];
                }
                // A submitted form alone isn't WhatsApp consent.
                $contactId = $this->insert('contacts', $fields + [
                    'vendors__id' => $id, 'wa_id' => $phone, 'whatsapp_opt_out' => 1,
                    'disable_ai_bot' => 1, 'disable_reply_bot' => 1,
                ]);
            } else {
                $contactId = $existing->_id;
                if ($first !== '' && trim((string) $existing->first_name) === ''
                    && trim((string) $existing->last_name) === '') {
                    DB::table('contacts')->where('vendors__id', $id)->where('_id', $contactId)
                        ->update($fields + ['updated_at' => now()]);
                }
            }

            $group = $this->named('contact_groups', $id, 'CRM Leads', []);
            $this->attach('group_contacts', $contactId, 'contact_groups__id', $group);
            $labels = [self::SOURCES[$lead['source']] => ['#E7EFFC', '#234B87']];
            if (!$existing) {
                $labels['New Contact'] = ['#E1F9DA', '#175E35'];
            }
            foreach ($labels as $name => [$background, $text]) {
                $label = $this->named('labels', $id, $name, ['bg_color' => $background, 'text_color' => $text]);
                $this->attach('contact_labels', $contactId, 'labels__id', $label);
            }
            DB::table('crm_receipts')->insert($key + ['payload_digest' => $payload]);
            $counter = $existing ? 'matched_count' : 'created_count';
            DB::table('crm_bridges')->where('vendor_id', $id)->increment($counter, 1, [
                'last_source' => $lead['source'], 'last_sync_at' => now(),
            ]);
            return $existing ? [200, ['status' => 'matched']] : [201, ['status' => 'created']];
        }, 3);
    }

    private function insert(string $table, array $values): int
    {
        return DB::table($table)->insertGetId($values + [
            '_uid' => (string) Str::uuid(), 'status' => 1, 'created_at' => now(), 'updated_at' => now(),
        ], '_id');
    }

    private function named(string $table, int $id, string $title, array $fields): int
    {
        $where = ['vendors__id' => $id, 'title' => $title];
        return DB::table($table)->where($where)->orderBy('_id')->value('_id')
            ?? $this->insert($table, $where + $fields);
    }

    private function attach(string $table, int $contactId, string $field, int $target): void
    {
        $where = ['contacts__id' => $contactId, $field => $target];
        if (!DB::table($table)->where($where)->exists()) {
            $this->insert($table, $where);
        }
    }
}
