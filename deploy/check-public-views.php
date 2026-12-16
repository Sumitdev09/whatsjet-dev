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
    'layouts/navbars/navs/auth', 'contact/contact',
] as $view) {
    $source = file_get_contents($root . '/resources/views/' . $view . '.blade.php');
    try {
        token_get_all($compiler->compileString($source), TOKEN_PARSE);
    } catch (Throwable $error) {
        throw new RuntimeException("Cannot compile view {$view}: " . $error->getMessage(), 0, $error);
    }
}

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
