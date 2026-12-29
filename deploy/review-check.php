<?php
declare(strict_types=1);
// CLI smoke checks on isolated accounts. Never registers an HTTP route.
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

if (PHP_SAPI !== 'cli' || getenv('WHATSJET_VPS') !== 'local') exit(1);
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$path = $argv[2];
$request = Request::create(getenv('APP_URL').$path,'GET');
$app->instance('request', $request);
$kernel->bootstrap();
if ($argv[1] !== 'guest') {
    $user = App\Yantrana\Components\Auth\Models\AuthModel::where('email',$argv[1].'@example.test')->firstOrFail();
    auth()->setUser($user);
}
$response = $kernel->handle($request);
$body = $response->getContent();
$passed = $response->getStatusCode() === 200;
if ($argv[1] === 'guest') {
    $passed = $passed && str_contains($body,'lwLoginEmail');
} else {
    foreach (['id="wjPhoneDock"','id="wjPhoneMore"','id="wjMenuClose"','id="sidenav-main"','id="wjFind"'] as $tag) {
        $passed = $passed && substr_count($body, $tag) === 1;
    }
    $passed = $passed && !str_contains($body,'id="wjPin"');
}
fwrite(STDERR, 'WhatsJet review check '.$path.' '.$response->getStatusCode().' '.($passed?'OK':'CHECK').PHP_EOL);
exit($passed ? 0 : 1);
