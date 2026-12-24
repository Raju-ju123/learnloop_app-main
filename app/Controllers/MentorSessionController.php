<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\MentorSession;
use App\Models\SessionRegistration;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MentorSessionController extends Controller
{
    public function index()
    {
        $sessions = MentorSession::with(['mentor', 'course', 'registrations.student'])
            ->withCount('registrations')
            ->latest()
            ->get();
        $courses = Course::all();

        return view('sessions.index', compact('sessions', 'courses'));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        if (!$user->is_verified_mentor && $user->role !== 'admin') {
            return back()->with('error', 'Hanya mentor terverifikasi dosen (nilai minimal A-) yang dapat membuka sesi.');
        }

        $validated = $request->validate([
            'course_id' => 'required|integer|exists:courses,id',
            'topic' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'session_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'max_quota' => 'required|integer|min:1|max:20',
        ]);

        if ($user->role !== 'admin') {
            $mastersCourse = $user->masteredSkills()
                ->where('course_id', $validated['course_id'])
                ->whereIn('grade', ['A', 'A-'])
                ->exists();

            if (!$mastersCourse) {
                return back()->with('error', 'Anda hanya dapat membuka sesi untuk mata kuliah yang dikuasai dengan nilai minimal A-.');
            }
        }

        $validated['mentor_id'] = $user->id;
        MentorSession::create($validated);

        return back()->with('success', 'Sesi mentoring berhasil dibuat (Format 80% praktik, 20% teori).');
    }

    public function join(Request $request, MentorSession $session)
    {
        $userId = $request->user()->id;

        if ((int) $session->mentor_id === $userId) {
            return back()->with('error', 'Mentor tidak dapat mendaftar ke sesinya sendiri.');
        }

        if (Carbon::parse($session->session_date)->isBefore(today())) {
            return back()->with('error', 'Tidak dapat mendaftar ke sesi yang sudah lewat.');
        }

        return DB::transaction(function () use ($session, $userId) {
            $lockedSession = MentorSession::lockForUpdate()->findOrFail($session->id);

            $alreadyRegistered = SessionRegistration::where('session_id', $lockedSession->id)
                ->where('student_id', $userId)
                ->exists();

            if ($alreadyRegistered) {
                return back()->with('error', 'Anda sudah terdaftar pada sesi ini.');
            }

            $currentCount = SessionRegistration::where('session_id', $lockedSession->id)->count();
            if ($currentCount >= $lockedSession->max_quota) {
                return back()->with('error', 'Kuota sesi sudah penuh.');
            }

            SessionRegistration::create([
                'session_id' => $lockedSession->id,
                'student_id' => $userId,
            ]);

            return back()->with('success', 'Berhasil mendaftar ke sesi mentoring!');
        });
    }

    public function checkIn(Request $request, MentorSession $session)
    {
        $reg = SessionRegistration::where('session_id', $session->id)
            ->where('student_id', $request->user()->id)
            ->firstOrFail();

        $sessionStart = Carbon::parse($session->session_date . ' ' . $session->start_time);
        $sessionEnd = Carbon::parse($session->session_date . ' ' . $session->end_time);
        $now = now();

        if ($now->lt($sessionStart->copy()->subMinutes(15))) {
            return back()->with('error', 'Check-in baru dibuka maksimal 15 menit sebelum sesi dimulai.');
        }

        if ($now->gt($sessionEnd->copy()->addMinutes(30))) {
            return back()->with('error', 'Waktu check-in untuk sesi ini sudah berakhir.');
        }

        $reg->update([
            'checked_in' => true,
            'checked_in_at' => $now,
        ]);

        return back()->with('success', 'Check-in kehadiran tervalidasi!');
    }
}