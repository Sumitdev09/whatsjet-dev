<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Artisan::command('whatsjet:activate-admin', function () {
    $admin = Illuminate\Support\Facades\DB::table('users')
        ->where('_id', 1)->where('user_roles__id', 1)->where('username', 'superadmin')
        ->where('status', 0)->whereNull('password')->whereNull('email');
    if (!$admin->exists()) {
        $this->error('No uninitialized administrator found. Existing accounts are unchanged.');
        return 1;
    }

    $email = trim((string) $this->ask('Administrator email'));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $this->error('Enter a valid email address.');
        return 1;
    }
    $password = (string) $this->secret('New password (12 to 72 bytes)');
    if (strlen($password) < 12 || strlen($password) > 72 || $password !== $this->secret('Repeat password')) {
        $this->error('Passwords must match and be 12 to 72 bytes long.');
        return 1;
    }
    $updated = $admin->update([
        'email' => $email,
        'password' => Illuminate\Support\Facades\Hash::make($password),
        'status' => 1,
        'updated_at' => now(),
    ]);
    if (!$updated) {
        $this->error('Administrator activation failed.');
        return 1;
    }
    $this->info('Administrator activated.');
    return 0;
})->purpose('Activate the administrator on a fresh WhatsJet installation');
