<?php
chdir(__DIR__);
if (!file_exists('.env')) {
    $template = file_get_contents('.env.example');
    file_put_contents('.env', str_replace('APP_KEY=', 'APP_KEY=base64:'.base64_encode(random_bytes(32)), $template));
}
if (!file_exists('database/database.sqlite')) touch('database/database.sqlite');
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
if (config('database.default') !== 'sqlite') {
    exit("Use SQLite for demo setup.\n");
}
exit($kernel->call('migrate', ['--force'=>true, '--seed'=>true], new Symfony\Component\Console\Output\ConsoleOutput));
