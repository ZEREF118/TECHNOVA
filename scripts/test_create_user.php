<?php
// Quick script to create a test user via Eloquent.
// Run: php scripts/test_create_user.php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$email = 'test+' . time() . '@example.com';
$username = 'testuser' . time();

try {
    $user = User::create([
        'name' => 'Test User',
        'username' => $username,
        'email' => $email,
        'password' => Hash::make('secret123'),
    ]);

    echo "OK: Created user id {$user->id} username {$username} email {$email}\n";
    exit(0);
} catch (\Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
