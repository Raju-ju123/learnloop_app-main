<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Feedback;
use App\Models\MentorSession;
use App\Models\SessionRegistration;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MentorSessionController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $onlyAvailable = $request->boolean('only_available');

        $sessions = MentorSession::with(['mentor', 'course', 'registrations.student'])
            ->withCount('registrations')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('topic', 'like', "%{$q}%")
                        ->orWhere('location', 'like', "%{$q}%")
                        ->orWhereHas('course', fn ($c) => $c->where('name', 'like', "%{$q}%"))
                        ->orWhereHas('mentor', fn ($m) => $m->where('name', 'like', "%{$q}%")->orWhere('nim', 'like', "%{$q}%"));
                });
            })
            ->latest()
            ->get();

        if ($onlyAvailable) {
            $sessions = $sessions->filter(fn ($s) => $s->remainingQuota() > 0)->values();
        }

        $mentors = \App\Models\User::with(['masteredSkills.course'])
            ->where('role', '!=', 'admin')
            ->where(fn ($query) => $query->where('role', 'mentor')->orWhere('is_verified_mentor', true))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('nim', 'like', "%{$q}%")
                        ->orWhereHas('masteredSkills.course', fn ($c) => $c->where('name', 'like', "%{$q}%"));
                });
            })
            ->get();

        $courses = Course::all();
        $sentSessionFeedbackIds = Feedback::where('target_type', 'session')
            ->where('sender_id', $request->user()->id)
            ->pluck('target_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        return view('sessions.index', compact('sessions', 'mentors', 'courses', 'sentSessionFeedbackIds', 'q', 'onlyAvailable'));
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

        if (Carbon::parse($validated['session_date'] . ' ' . $validated['start_time'])->isPast()) {
            return back()->withInput()->with('error', 'Jam mulai sesi tidak boleh sudah lewat dari waktu sekarang.');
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

        $sessionDate = Carbon::parse($session->session_date)->toDateString();
        if (Carbon::parse($sessionDate . ' ' . $session->end_time)->isPast()) {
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

        if ($reg->checked_in) {
            return back()->with('error', 'Anda sudah melakukan check-in pada sesi ini.');
        }

        $sessionDate = Carbon::parse($session->session_date)->toDateString();
        $sessionStart = Carbon::parse($sessionDate . ' ' . $session->start_time);
        $sessionEnd = Carbon::parse($sessionDate . ' ' . $session->end_time);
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