<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use App\Models\MentorApplication;
use App\Models\User;
$approvedUserIds = MentorApplication::where('status', 'approved')->pluck('user_id')->toArray();
User::where('role', '!=', 'admin')->each(function ($user) use ($approvedUserIds) {
    $isApprovedMentor = ($user->email === 'mentor@learnloop.test') || in_array($user->id, $approvedUserIds);
    $user->update([
        'role' => $isApprovedMentor ? 'mentor' : 'student',
        'is_verified_mentor' => $isApprovedMentor,
        'mentor_status' => $isApprovedMentor ? 'approved' : 'none',
    ]);
});
echo "Status peran User dan Mentor berhasil dirapikan!" . PHP_EOL;