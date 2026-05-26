<?php
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

try {
    $db = $app->make('db');
    $pdo = $db->connection()->getPdo();
    echo 'db_connected: yes\n';
    echo 'driver: ' . $db->getDefaultConnection() . "\n";
} catch (Throwable $e) {
    echo 'db_error: ' . $e->getMessage() . PHP_EOL;
}
