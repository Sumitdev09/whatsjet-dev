<?php

namespace App\Http\Controllers;

use App\Support\Branding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BrandingController extends Controller
{
    public function edit()
    {
        return view('configuration.branding');
    }

    public function save(Request $request)
    {
        $rules = [
            'name' => ['required', 'string', 'max:80', 'regex:/^[^<>\x00-\x1F]+$/u'],
            'brand_display' => ['required', 'in:both,logo'],
            'remove' => ['sometimes', 'array'],
            'remove.*' => ['in:' . implode(',', Branding::SLOTS)],
        ];
        foreach (Branding::SLOTS as $key) {
            $rules[$key] = ['nullable', 'file', 'max:2048', 'mimes:png,jpg,jpeg,webp'];
        }
        $input = $request->validate($rules);
        $images = [];
        foreach (Branding::SLOTS as $key) {
            if ($request->hasFile($key)) {
                $images[$key] = Branding::normalize($request->file($key), $key);
            } elseif (in_array($key, $input['remove'] ?? [], true)) {
                $images[$key] = null;
            }
        }
        Branding::save(trim($input['name']), $input['brand_display'], $images);
        return redirect()->route('central.branding')->with('branding_saved', true);
    }

    public function image(string $slot, string $hash)
    {
        abort_unless(in_array($slot, Branding::SLOTS, true), 404);
        $value = DB::table('configurations')->where('name', Branding::PREFIX . $slot)->value('value');
        $bytes = base64_decode((string) $value, true);
        abort_unless($bytes && str_starts_with($bytes, "\x89PNG\r\n\x1a\n") && hash_equals(hash('sha256', $bytes), $hash), 404);
        return response($bytes, 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
