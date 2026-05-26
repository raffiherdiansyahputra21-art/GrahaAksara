<?php
require __DIR__ . '/../vendor/autoload.php';
$exists = class_exists('App\\Models\\Kategori');
echo $exists ? "yes\n" : "no\n";
