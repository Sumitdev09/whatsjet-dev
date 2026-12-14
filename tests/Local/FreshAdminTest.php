<?php

namespace Tests\Local;

use App\Yantrana\Components\Campaign\Repositories\CampaignRepository;
use App\Yantrana\Components\Vendor\Repositories\VendorRepository;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FreshAdminTest extends TestCase
{
    use DatabaseTransactions;

    public function test_encrypted_sign_in_and_dashboard_on_fresh_schema(): void
    {
        if (getenv('WHATSJET_DISPOSABLE_TEST') !== 'yes') {
            $this->markTestSkipped('Requires a disposable database with a fresh administrator seed.');
        }

        $this->withoutExceptionHandling();
        $password = bin2hex(random_bytes(22));
        $email = 'local-admin@example.test';
        $this->assertSame(1, DB::table('users')->where('_id', 1)
            ->whereNull('password')->whereNull('email')->where('status', 0)
            ->update(['email' => $email, 'password' => Hash::make($password), 'status' => 1]));

        $this->get('/auth/login')->assertOk();
        $encrypt = function (string $text): string {
            $this->assertTrue(openssl_public_encrypt(
                $text, $data, config('__tech.form_encryption.default_rsa_public_key')
            ));

            return base64_encode($data);
        };
        $this->post('/auth/login', [
            $encrypt('email') => $encrypt($email),
            $encrypt('password') => $encrypt($password),
        ], ['X-Requested-With' => 'XMLHttpRequest'])->assertOk();

        $this->assertAuthenticated();
        $this->get('/central-console')->assertOk();
        $this->assertCount(12, app(VendorRepository::class)->vendorRegistrationsStats());
        $this->assertSame(0, app(CampaignRepository::class)->fetchCampaignListPaginatedData()->total());
    }
}
