<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\SessionRegistration;
use App\Models\StudyMatch;
use App\Models\User;

class AdminController extends Controller
{
    private const QUALIFYING_GRADES = ['A', 'A-'];

    public function index()
    {
        $pendingMentors = User::with(['masteredSkills.course'])
            ->where('role', 'student')
            ->where('is_verified_mentor', false)
            ->whereHas('masteredSkills', function ($q) {
                $q->whereIn('grade', self::QUALIFYING_GRADES);
            })
            ->get();

        $verifiedMentors = User::with('masteredSkills.course')
            ->where('is_verified_mentor', true)
            ->where('role', '!=', 'admin')
            ->get();

        $feedbacks = Feedback::with(['sender', 'recipient'])->latest()->get();

        $stats = [
            'total_matches' => StudyMatch::count(),
            'completed_matches' => StudyMatch::where('status', 'completed')->count(),
            'total_registrations' => SessionRegistration::count(),
            'checked_in_count' => SessionRegistration::where('checked_in', true)->count(),
        ];

        return view('admin.index', compact('pendingMentors', 'verifiedMentors', 'feedbacks', 'stats'));
    }

    public function verifyMentor(User $user)
    {
        if ($user->role === 'admin') {
            return back()->with('error', 'Role admin tidak dapat diubah menjadi mentor.');
        }

        $hasQualifyingGrade = $user->masteredSkills()
            ->whereIn('grade', self::QUALIFYING_GRADES)
            ->exists();

        if (!$hasQualifyingGrade) {
            return back()->with('error', 'Calon mentor harus memiliki nilai mata kuliah minimal A- pada keahlian yang dikuasai.');
        }

        $user->update([
            'role' => 'mentor',
            'is_verified_mentor' => true,
        ]);

        return back()->with('success', "Mentor {$user->name} berhasil diverifikasi.");
    }
}