<?php

namespace Tests\Local;

use App\Yantrana\Components\Auth\Models\AuthModel;
use App\Yantrana\Components\Contact\Repositories\ContactRepository;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class VendorTest extends TestCase
{
    use DatabaseTransactions;

    public function test_vendor_pages_and_contact_separation(): void
    {
        if (getenv('WHATSJET_DISPOSABLE_TEST') !== 'yes') {
            $this->markTestSkipped('Requires a disposable database.');
        }
        $this->withoutExceptionHandling();
        $vendor = fn () => DB::table('vendors')->insertGetId([
            '_uid' => (string) Str::uuid(), 'title' => 'Test workspace',
            'created_at' => now(), 'status' => 1, 'slug' => Str::random(16),
        ], '_id');
        $first = $vendor();
        $second = $vendor();
        $user = DB::table('users')->insertGetId([
            '_uid' => (string) Str::uuid(), 'username' => Str::random(12),
            'first_name' => 'Vendor', 'email' => 'vendor@example.test',
            'user_roles__id' => 2, 'vendors__id' => $first, 'status' => 1,
            'created_at' => now(), 'updated_at' => now(),
        ], '_id');
        $this->actingAs(AuthModel::findOrFail($user));
        $this->assertEquals($first, getVendorId());
        $contacts = app(ContactRepository::class);
        $contacts->storeContact(['first_name' => 'Sample', 'phone_number' => '12025550123']);
        $uid = DB::table('contacts')->where('vendors__id', $first)->value('_uid');
        $this->assertNotEmpty($uid);
        $this->assertSame('Sample', $contacts->getVendorContact($uid)->first_name);
        $this->assertEmpty($contacts->getVendorContact($uid, $second));
        foreach (['', '/contacts/list', '/whatsapp/templates', '/whatsapp/campaign',
            '/whatsapp/contact/chat', '/bot-replies/bot-flows'] as $path) {
            $this->get('/vendor-console'.$path)->assertOk();
        }
    }
}
