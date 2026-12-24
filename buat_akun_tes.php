<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

User::updateOrCreate(
    ['email' => 'admin@learnloop.test'],
    ['name' => 'Admin Kaprodi', 'nim' => 'ADM001', 'role' => 'admin', 'is_verified_mentor' => false, 'mentor_status' => 'none', 'password' => Hash::make('password123')]
);

User::updateOrCreate(
    ['email' => 'user@learnloop.test'],
    ['name' => 'Mahasiswa Belajar', 'nim' => '2301001', 'semester' => 3, 'age' => 19, 'role' => 'student', 'is_verified_mentor' => false, 'mentor_status' => 'none', 'password' => Hash::make('password123')]
);

User::updateOrCreate(
    ['email' => 'mentor@learnloop.test'],
    ['name' => 'Mentor Terverifikasi', 'nim' => '2101009', 'semester' => 5, 'age' => 21, 'role' => 'mentor', 'is_verified_mentor' => true, 'mentor_status' => 'approved', 'password' => Hash::make('password123')]
);

foreach (User::select('id','name','nim','email','role','is_verified_mentor','mentor_status')->get() as $u) {
    echo json_encode($u->toArray()) . PHP_EOL;
}
