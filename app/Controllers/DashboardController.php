<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\MentorSession;
use App\Models\StudyMatch;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user()->load(['skills.course', 'availabilities']);

        $matches = StudyMatch::with([
            'studentA',
            'studentB',
            'courseATeaches',
            'courseBTeaches',
            'messages.sender',
        ])
            ->where(function ($query) use ($user) {
                $query->where('student_a_id', $user->id)
                    ->orWhere('student_b_id', $user->id);
            })
            ->latest()
            ->get();

        $averageRating = Feedback::where('recipient_user_id', $user->id)->avg('rating');

        $upcomingSessions = MentorSession::with(['mentor', 'course', 'registrations'])
            ->withCount('registrations')
            ->whereDate('session_date', '>=', today())
            ->latest()
            ->take(4)
            ->get();

        return view('dashboard', compact('user', 'matches', 'averageRating', 'upcomingSessions'));
    }
}