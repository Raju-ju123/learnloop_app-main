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
        if ($user->role === 'admin') {
            return redirect()->route('admin.index');
        }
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
        $sentMatchFeedbackIds = Feedback::where('target_type', 'match')
            ->where('sender_id', $user->id)
            ->pluck('target_id')
            ->map(fn ($id) => (int) $id)
            ->all();
        $upcomingSessions = MentorSession::with(['mentor', 'course', 'registrations'])
            ->withCount('registrations')
            ->whereDate('session_date', '>=', today())
            ->latest()
            ->take(4)
            ->get();
        if ($user->role === 'mentor') {
            $mySessions = MentorSession::with(['course', 'registrations.student'])
                ->withCount('registrations')
                ->where('mentor_id', $user->id)
                ->latest()
                ->get();
            return view('mentor.dashboard', compact('user', 'mySessions', 'matches', 'averageRating', 'upcomingSessions'));
        }
        return view('dashboard', compact('user', 'matches', 'averageRating', 'sentMatchFeedbackIds', 'upcomingSessions'));
    }
}