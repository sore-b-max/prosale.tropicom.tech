<?php
define('LARAVEL_START', microtime(true));
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->call('migrate:fresh', ['--seed' => true, '--force' => true]);
echo "<pre>" . $kernel->output() . "</pre>";
echo "<strong style='color:green'>Terminé !</strong>";