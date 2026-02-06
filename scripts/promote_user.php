<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

/* Bootstrap the framework (so models, DB, etc. work) */
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

$email = $argv[1] ?? null;
if (!$email) {
    echo "Usage: php scripts/promote_user.php user@example.com\n";
    exit(1);
}

$user = User::where('email', $email)->first();
if (!$user) {
    echo "not found\n";
    exit(2);
}

$user->role = 'admin';
$user->save();

echo "ok\n";
