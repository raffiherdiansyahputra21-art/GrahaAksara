<?php

require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);

$kernel->bootstrap();

$app[\Illuminate\Contracts\Console\Kernel::class]->call('db:seed', [
    '--class' => 'WhyFeatureSeeder',
]);

echo "Done seeding!";
