<?php
require __DIR__ . '/../vendor/autoload.php';

echo 'class_exists:' . (class_exists('App\\Models\\Kategori') ? 'yes' : 'no') . PHP_EOL;

try {
    echo 'count:' . \App\Models\Kategori::count() . PHP_EOL;
} catch (Throwable $e) {
    echo 'db_error:' . $e->getMessage() . PHP_EOL;
}
