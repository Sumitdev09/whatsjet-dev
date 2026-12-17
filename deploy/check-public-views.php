<?php

// Compile public views during the image build, without connecting to a database.
use Illuminate\Config\Repository;
use Illuminate\Container\Container;
use Illuminate\Filesystem\Filesystem;
use Illuminate\View\Compilers\BladeCompiler;

$root = dirname(__DIR__);
require $root . '/vendor/autoload.php';
Container::getInstance()->instance('config', new Repository(['app' => ['locale' => 'en']]));
$compiler = new BladeCompiler(new Filesystem(), sys_get_temp_dir());
foreach ([
    'outer-home-3', 'jet/public-nav', 'jet/workflows', 'jet/plans',
    'jet/public-shell', 'jet/hero', 'jet/examples', 'jet/inbox', 'jet/footer', 'jet/credit', 'jet/legal',
    'configuration/website', 'configuration/general', 'configuration/branding', 'jet/brand', 'layouts/navbars/sidebar',
    'layouts/navbars/navs/auth', 'contact/contact', 'dashboard', 'layouts/app', 'whatsapp/chat',
] as $view) {
    $source = file_get_contents($root . '/resources/views/' . $view . '.blade.php');
    // Full component registration normally occurs during application boot.
    if (in_array($view, ['layouts/app', 'whatsapp/chat'], true)) {
        $compiler->withoutComponentTags();
    }
    try {
        token_get_all($compiler->compileString($source), TOKEN_PARSE);
    } catch (Throwable $error) {
        throw new RuntimeException("Cannot compile view {$view}: " . $error->getMessage(), 0, $error);
    }
}

// Check the settings schema and policy links before the web server is started.
foreach (['config/__settings.php', 'routes/web.php', 'app/Support/Branding.php', 'app/Http/Controllers/BrandingController.php'] as $file) {
    token_get_all(file_get_contents($root . '/' . $file), TOKEN_PARSE);
}
$documents = \App\Support\JetWebsite::policies();
$fields = \App\Support\JetWebsite::fields();
$footer = file_get_contents($root . '/resources/views/jet/footer.blade.php');
foreach ($documents as $slug => $doc) {
    if (!preg_match('/^[a-z-]+$/D', $slug) || !str_contains($footer, "'" . $slug . "'")) {
        throw new RuntimeException("Invalid or missing footer policy: {$slug}");
    }
    foreach (['title', 'summary', 'body', 'subject'] as $part) {
        if (empty($fields['jet_web_' . $slug . '_' . $part]['sample'])) {
            throw new RuntimeException("Missing policy field: {$slug}.{$part}");
        }
    }
}
foreach ($fields as $key => $field) {
    if (!preg_match('/^jet_web_[a-z0-9_]+$/D', $key) || mb_strlen($field['sample']) > $field['limit']) {
        throw new RuntimeException("Invalid website setting: {$key}");
    }
}
// Test the same filtered fields used by requests, not just the full admin schema.
$homeFields = \App\Support\JetWebsite::fieldsForPage('home');
$homeDefaults = require $root . '/resources/jet/home.php';
foreach ($homeDefaults as $items) {
    foreach (array_keys($items) as $name) {
        if (!isset($homeFields['jet_web_' . $name])) {
            throw new RuntimeException("Missing homepage content: {$name}");
        }
    }
}
foreach (array_merge([null, 'home'], array_keys($documents)) as $page) {
    $selected = \App\Support\JetWebsite::fieldsForPage($page);
    foreach (array_keys($documents) as $slug) {
        if (isset($selected['jet_web_' . $slug . '_body']) !== ($page === $slug)) {
            throw new RuntimeException("Incorrect policy text selection: {$slug}");
        }
    }
}
echo 'Homepage content checked: ' . count($homeFields) . " fields including campaign messages.\n";
$policyRoute = new \Illuminate\Routing\Route(['GET'], 'legal/{policy?}', ['uses' => 'ViewController@show']);
$policyRoute->whereIn('policy', array_keys($documents));
foreach (array_merge([''], array_keys($documents)) as $slug) {
    if (!$policyRoute->matches(\Illuminate\Http\Request::create(rtrim('/legal/' . $slug, '/')))) {
        throw new RuntimeException("Unreachable policy URL: {$slug}");
    }
}
if ($policyRoute->matches(\Illuminate\Http\Request::create('/legal/unknown-document'))) {
    throw new RuntimeException('Unknown policies must not match a public route.');
}
echo 'WhatsJet website fields checked: ' . count($fields) . '. Policy URLs checked: ' . (count($documents) + 1) . "\n";

$plans = require $root . '/config/lw-plans.php';
$enabled = 0;
foreach ($plans['paid'] as $key => $plan) {
    if ($key !== $plan['id']) {
        throw new RuntimeException("Invalid subscription identifier: {$key}");
    }
    if (!$plan['enabled']) {
        continue;
    }
    $enabled++;
    foreach ($plan['charges'] as $period => $rate) {
        if ($rate['enabled'] && (!is_numeric($rate['charge']) || $rate['charge'] < 0)) {
            throw new RuntimeException("Invalid subscription amount: {$key} {$period}");
        }
    }
}
echo "WhatsJet public views compiled. Default paid plans enabled: {$enabled}\n";
