<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$services = DB::select('DESCRIBE services');
echo "Services table columns:\n";
foreach($services as $col) {
    echo "- " . $col->Field . "\n";
}

$works = DB::select('DESCRIBE works');
echo "\nWorks table columns:\n";
foreach($works as $col) {
    echo "- " . $col->Field . "\n";
}









