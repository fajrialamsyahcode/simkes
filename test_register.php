<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $user = \App\Models\User::create([
        'name' => 'Test User',
        'email' => 'test' . rand() . '@test.com',
        'password' => \Illuminate\Support\Facades\Hash::make('password'),
        'role' => 'peserta',
        'is_active' => true,
    ]);
    echo "User created: " . $user->id . "\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n" . $e->getTraceAsString();
}
