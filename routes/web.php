<?php

use App\Http\Controllers\AccountProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\MatchingController;
use App\Http\Controllers\MatchMessageController;
use App\Http\Controllers\MentorProfileViewController;
use App\Http\Controllers\MentorSessionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfileSkillController;
use App\Http\Controllers\RoleAuthController;
use App\Http\Controllers\StudentProfileController;
use App\Http\Middleware\EnsureIsAdmin;
use App\Models\ChatMessage;
use App\Models\MentorSession;
use App\Models\SessionRegistration;
use App\Models\StudyMatch;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Rute Portal Autentikasi Asli (RoleAuthController)
Route::middleware('guest')->group(function () {
    Route::get('/login', [RoleAuthController::class, 'showPortal'])->name('login');
    Route::get('/register', [RoleAuthController::class, 'showPortal'])->name('register');
    Route::post('/portal/login', [RoleAuthController::class, 'loginByRole'])->name('portal.login');
    Route::post('/portal/register-user', [RoleAuthController::class, 'registerUser'])->name('portal.register.user');
});

Route::post('/logout', [RoleAuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil & Akun
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/account/profile', [AccountProfileController::class, 'update'])->name('account.profile.update');

    // Skill & Jadwal
    Route::get('/profile/skills', [ProfileSkillController::class, 'edit'])->name('profile.skills.edit');
    Route::post('/profile/skills', [ProfileSkillController::class, 'update'])->name('profile.skills.update');
    Route::delete('/profile/availabilities/{availability}', [ProfileSkillController::class, 'destroyAvailability'])->name('profile.availabilities.destroy');

    // Student Portal Routes
    Route::prefix('student')->name('student.')->group(function () {
        Route::get('/notifications', function () {
            $uid = auth()->id();
            $hasHiddenReg = Schema::hasColumn('session_registrations', 'student_notif_hidden');
            $mentorNotifs = SessionRegistration::with(['session.mentor', 'session.course'])
                ->where('student_id', $uid)
                ->when($hasHiddenReg, fn ($q) => $q->where(fn ($sub) => $sub->where('student_notif_hidden', false)->orWhereNull('student_notif_hidden')))
                ->latest()
                ->get();
            $hasHiddenMatch = Schema::hasColumn('study_matches', 'student_notif_hidden');
            $partnerNotifs = StudyMatch::with(['studentA', 'studentB', 'courseATeaches', 'courseBTeaches'])
                ->where(fn ($q) => $q->where('student_a_id', $uid)->orWhere('student_b_id', $uid))
                ->when($hasHiddenMatch, fn ($q) => $q->where(fn ($sub) => $sub->where('student_notif_hidden', false)->orWhereNull('student_notif_hidden')))
                ->latest()
                ->get();
            return view('student.notifications', compact('partnerNotifs', 'mentorNotifs'));
        })->name('notifications');
        Route::post('/notifications/clear', function () {
            if (Schema::hasColumn('session_registrations', 'student_notif_hidden')) {
                SessionRegistration::where('student_id', auth()->id())->update(['student_notif_hidden' => true]);
            }
            return back()->with('success', 'Notifikasi berhasil dibersihkan.');
        })->name('notifications.clear');
        Route::post('/notifications/mentor/{registration}/dismiss', function (SessionRegistration $registration) {
            if ((int) $registration->student_id !== (int) auth()->id()) {
                abort(403);
            }
            if (Schema::hasColumn('session_registrations', 'student_notif_hidden')) {
                $registration->update(['student_notif_hidden' => true]);
            }
            return back()->with('success', 'Notifikasi sesi dihapus.');
        })->name('notifications.mentor.dismiss');
        Route::post('/notifications/partner/{match}/dismiss', function (StudyMatch $match) {
            $uid = (int) auth()->id();
            if ($uid !== (int) $match->student_a_id && $uid !== (int) $match->student_b_id) {
                abort(403);
            }
            if (Schema::hasColumn('study_matches', 'student_notif_hidden')) {
                $match->update(['student_notif_hidden' => true]);
            }
            return back()->with('success', 'Notifikasi partner dihapus.');
        })->name('notifications.partner.dismiss');
        Route::get('/profile', [StudentProfileController::class, 'show'])->name('profile.show');
        Route::get('/profile/edit', [StudentProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/profile/update', [StudentProfileController::class, 'update'])->name('profile.update');
        Route::get('/partners', function (Request $request) {
            $user = auth()->user();
            $uid = $user->id;
            $q = trim((string) $request->query('q', ''));
            $onlyMatch = $request->boolean('only_match');

            $myNeededIds = $user->neededSkills()->pluck('course_id')->map(fn ($id) => (int) $id)->all();
            $myMasteredIds = $user->masteredSkills()->pluck('course_id')->map(fn ($id) => (int) $id)->all();
            $myCourseIds = array_unique(array_merge($myNeededIds, $myMasteredIds));

            $students = User::where('role', '!=', 'admin')
                ->where('id', '!=', $uid)
                ->where('role', '!=', 'mentor')
                ->where('is_verified_mentor', false)
                ->when($q !== '', function ($query) use ($q) {
                    $query->where(function ($sub) use ($q) {
                        $sub->where('name', 'like', "%{$q}%")
                            ->orWhere('nim', 'like', "%{$q}%");
                    });
                })
                ->with(['skills.course', 'availabilities'])
                ->get()
                ->map(function ($st) use ($myCourseIds) {
                    $stCourseNames = $st->skills
                        ->map(fn ($sk) => $sk->course->name ?? null)
                        ->filter()
                        ->unique()
                        ->values();
                    $shared = $st->skills
                        ->filter(fn ($sk) => in_array((int) $sk->course_id, $myCourseIds, true))
                        ->map(fn ($sk) => $sk->course->name ?? null)
                        ->filter()
                        ->unique()
                        ->values();
                    $score = $stCourseNames->isNotEmpty()
                        ? min(100, (int) round(($shared->count() / max(1, count($myCourseIds))) * 100))
                        : 0;
                    $st->shared_courses = $shared;
                    $st->all_courses = $stCourseNames;
                    $st->match_score = $score;
                    $st->is_recommended = $shared->isNotEmpty();
                    return $st;
                });

            if ($onlyMatch) {
                $students = $students->filter(fn ($st) => $st->is_recommended)->values();
            }

            $myMatches = StudyMatch::where('student_a_id', $uid)
                ->orWhere('student_b_id', $uid)
                ->get();

            return view('student.partners', compact('students', 'myMatches', 'q', 'onlyMatch'));
        })->name('partners');
        Route::post('/partners/request', function (Request $request) {
            $data = $request->validate([
                'partner_id' => 'required|integer|exists:users,id',
                'topic' => 'nullable|string|max:255',
            ]);
            $uid = (int) auth()->id();
            $partnerId = (int) $data['partner_id'];
            if ($uid === $partnerId) {
                return back()->with('error', 'Tidak dapat mengirim permintaan ke diri sendiri.');
            }
            $firstId = min($uid, $partnerId);
            $secondId = max($uid, $partnerId);
            $exists = StudyMatch::where('student_a_id', $firstId)
                ->where('student_b_id', $secondId)
                ->whereIn('status', ['pending', 'accepted'])
                ->exists();
            if ($exists) {
                return back()->with('error', 'Permintaan atau koneksi dengan mahasiswa ini sudah ada.');
            }
            $defaultCourseId = \App\Models\Course::value('id') ?? 1;
            StudyMatch::create([
                'student_a_id' => $firstId,
                'student_b_id' => $secondId,
                'course_a_teaches_id' => $defaultCourseId,
                'course_b_teaches_id' => $defaultCourseId,
                'matched_day' => 'Senin',
                'matched_time_slot' => '15:00 - 16:30',
                'status' => 'pending',
            ]);
            return back()->with('success', 'Permintaan partner belajar dikirim!');
        })->name('partners.request');
        Route::post('/partners/{match}/approve', function (StudyMatch $match) {
            $uid = (int) auth()->id();
            if ($uid !== (int) $match->student_a_id && $uid !== (int) $match->student_b_id) {
                abort(403);
            }
            $match->update(['status' => 'accepted']);
            return back()->with('success', 'Partner belajar disetujui! Ruang chat kini aktif.');
        })->name('partners.approve');
        Route::post('/partners/{match}/reject', function (StudyMatch $match) {
            $uid = (int) auth()->id();
            if ($uid !== (int) $match->student_a_id && $uid !== (int) $match->student_b_id) {
                abort(403);
            }
            $match->delete();
            return back()->with('success', 'Permintaan partner ditolak.');
        })->name('partners.reject');
    });

    // Mentor Portal Routes
    Route::prefix('mentor')->name('mentor.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/notifications', function () {
            $sessions = MentorSession::with(['course', 'registrations.student'])
                ->where('mentor_id', auth()->id())->latest()->get();
            return view('mentor.notifications', compact('sessions'));
        })->name('notifications');
        Route::post('/notifications/session/{session}/dismiss', function (MentorSession $session) {
            if ((int) $session->mentor_id !== (int) auth()->id()) {
                abort(403);
            }
            if (Schema::hasColumn('mentor_sessions', 'mentor_notif_hidden')) {
                $session->mentor_notif_hidden = true;
                $session->save();
            }
            return back()->with('success', 'Notifikasi status sesi dihapus.');
        })->name('notifications.session.dismiss');
        Route::post('/notifications/clear', function () {
            if (Schema::hasColumn('mentor_sessions', 'mentor_notif_hidden')) {
                MentorSession::where('mentor_id', auth()->id())
                    ->whereIn('status', ['approved', 'rejected'])
                    ->update(['mentor_notif_hidden' => true]);
            }
            return back()->with('success', 'Riwayat notifikasi Mentor berhasil dibersihkan.');
        })->name('notifications.clear');
        Route::get('/profile', [MentorProfileViewController::class, 'show'])->name('profile.view');
        Route::get('/profile/edit', fn () => view('mentor.profile', ['mentor' => auth()->user()]))->name('profile.edit');
        Route::match(['post', 'put', 'patch'], '/profile/update', function (Request $request) {
            $user = $request->user();
            $data = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'nim' => ['nullable', 'string', 'max:50'],
                'email' => ['nullable', 'email', 'max:255', 'unique:users,email,' . $user->id],
                'prodi' => ['nullable', 'string', 'max:255'],
                'semester' => ['nullable', 'integer', 'min:1', 'max:14'],
                'keahlian' => ['nullable', 'string', 'max:500'],
                'bio' => ['nullable', 'string', 'max:1000'],
                'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            ]);
            $updateData = [
                'name' => $data['name'],
                'nim' => $data['nim'] ?? $user->nim,
            ];
            if (!empty($data['email'])) {
                $updateData['email'] = $data['email'];
            }
            foreach (['prodi', 'semester', 'keahlian', 'bio'] as $col) {
                if (array_key_exists($col, $data) && Schema::hasColumn('users', $col)) {
                    $updateData[$col] = $data[$col];
                }
            }
            if (!empty($data['password'])) {
                $updateData['password'] = Hash::make($data['password']);
            }
            $user->update($updateData);
            return back()->with('success', 'Profil mentor berhasil diperbarui.');
        })->name('profile.update');
    });

    // Study Matching & Chat
    Route::get('/matching', [MatchingController::class, 'index'])->name('matching.index');
    Route::get('/matches', [MatchingController::class, 'index'])->name('matches.index');
    Route::post('/matching/find', [MatchingController::class, 'find'])->name('matching.find');
    Route::post('/matching/{match}/accept', [MatchingController::class, 'accept'])->name('matching.accept');
    Route::post('/matching/{match}/complete', [MatchingController::class, 'complete'])->name('matching.complete');
    Route::post('/matching/{match}/messages', [MatchingController::class, 'sendMessage'])->name('matching.messages.store');
    Route::post('/matches/{studyMatch}/messages', [MatchMessageController::class, 'store'])->name('matches.messages.store');

    Route::get('/chat', function () {
        $user = auth()->user();
        $uid = $user->id;
        $role = $user->role ?? 'student';
        $contacts = collect();

        if (in_array($role, ['student', 'user'], true)) {
            if (Schema::hasTable('study_matches')) {
                $hasReqCol = Schema::hasColumn('study_matches', 'requester_id');
                $approvedMatches = DB::table('study_matches')
                    ->where(function ($q) use ($uid, $hasReqCol) {
                        $q->where('student_a_id', $uid)->orWhere('student_b_id', $uid);
                        if ($hasReqCol) {
                            $q->orWhere('requester_id', $uid)->orWhere('partner_id', $uid);
                        }
                    })
                    ->whereIn('status', ['accepted', 'approved'])
                    ->orderByDesc('updated_at')
                    ->get();

                foreach ($approvedMatches as $m) {
                    $reqId = $m->requester_id ?? ($m->student_a_id ?? null);
                    $prtId = $m->partner_id ?? ($m->student_b_id ?? null);
                    $otherId = ((int) $reqId === (int) $uid) ? $prtId : $reqId;
                    $otherUser = User::find($otherId);
                    if ($otherUser) {
                        $contacts->push([
                            'type' => 'partner',
                            'room_id' => (int) $m->id,
                            'badge' => 'PARTNER 1-ON-1',
                            'name' => $otherUser->name . (!empty($otherUser->nim) ? ' (NIM ' . $otherUser->nim . ')' : ''),
                            'subtitle' => 'Jadwal: ' . ($m->matched_day ?? '-') . ' (' . ($m->matched_time_slot ?? '-') . ')',
                        ]);
                    }
                }
            }

            if (Schema::hasTable('session_registrations')) {
                $hasRegStatus = Schema::hasColumn('session_registrations', 'status');
                $approvedRegs = DB::table('session_registrations')
                    ->where('student_id', $uid)
                    ->when($hasRegStatus, fn ($q) => $q->whereIn('status', ['accepted', 'approved']))
                    ->orderByDesc('updated_at')
                    ->get();

                foreach ($approvedRegs as $reg) {
                    $sesId = $reg->session_id ?? ($reg->mentor_session_id ?? null);
                    $session = $sesId ? MentorSession::with(['mentor', 'course'])->find($sesId) : null;
                    if ($session) {
                        $contacts->push([
                            'type' => 'session',
                            'room_id' => (int) $session->id,
                            'badge' => 'SESI MENTOR',
                            'name' => ($session->mentor->name ?? 'Mentor') . ' — ' . ($session->topic ?? 'Sesi Bimbingan'),
                            'subtitle' => 'Mata Kuliah: ' . ($session->course->name ?? '-') . ' • Jadwal: ' . ($session->session_date ?? '-'),
                        ]);
                    }
                }
            }
        } elseif ($role === 'mentor') {
            $hasSesStatus = Schema::hasColumn('mentor_sessions', 'status');
            $mentorSessions = MentorSession::with(['course', 'registrations.student'])
                ->where('mentor_id', $uid)
                ->when($hasSesStatus, fn ($q) => $q->where('status', 'approved'))
                ->latest()
                ->get();

            foreach ($mentorSessions as $ms) {
                $approvedStudents = $ms->registrations
                    ? $ms->registrations->filter(fn ($r) => in_array($r->status ?? 'approved', ['accepted', 'approved'], true))
                    : collect();
                $studentNames = $approvedStudents->map(fn ($r) => $r->student->name ?? 'Mahasiswa')->filter()->implode(', ');
                $subtitle = 'Mata Kuliah: ' . ($ms->course->name ?? '-')
                    . ' • Jadwal: ' . ($ms->session_date ?? '-')
                    . ($studentNames !== '' ? ' • Peserta: ' . $studentNames : ' • Belum ada peserta');

                $contacts->push([
                    'type' => 'session',
                    'room_id' => (int) $ms->id,
                    'badge' => 'DISKUSI SESI MENTOR',
                    'name' => ($ms->topic ?? 'Sesi Bimbingan') . ' (' . $approvedStudents->count() . ' Peserta)',
                    'subtitle' => $subtitle,
                ]);
            }
        } else {
            $hasSesStatus = Schema::hasColumn('mentor_sessions', 'status');
            $allApprovedSessions = MentorSession::with(['mentor', 'course'])
                ->when($hasSesStatus, fn ($q) => $q->where('status', 'approved'))
                ->latest()
                ->get();

            foreach ($allApprovedSessions as $ms) {
                $contacts->push([
                    'type' => 'session',
                    'room_id' => (int) $ms->id,
                    'badge' => 'SESI TERVERIFIKASI',
                    'name' => ($ms->topic ?? 'Sesi Bimbingan') . ' — Mentor: ' . ($ms->mentor->name ?? '-'),
                    'subtitle' => 'Mata Kuliah: ' . ($ms->course->name ?? '-') . ' • Jadwal: ' . ($ms->session_date ?? '-'),
                ]);
            }
        }

        return view('chat.index', compact('contacts'));
    })->name('chat.index');

    Route::get('/chat/{type}/{id}', function (string $type, int $id) {
        if (!in_array($type, ['partner', 'session'], true)) {
            return redirect()->route('chat.index')->with('error', 'Ruang chat tidak valid.');
        }

        $user = auth()->user();
        $uid = (int) $user->id;
        $role = $user->role ?? 'student';
        $roomId = $id;
        $roomTitle = 'Ruang Diskusi';
        $roomSubtitle = '';

        if ($type === 'partner') {
            $match = Schema::hasTable('study_matches')
                ? DB::table('study_matches')
                    ->where('id', $id)
                    ->whereIn('status', ['accepted', 'approved'])
                    ->first()
                : null;

            if (!$match) {
                return redirect()->route('chat.index')->with('error', 'Chat partner hanya tersedia setelah match disetujui.');
            }

            $reqId = (int) ($match->requester_id ?? ($match->student_a_id ?? 0));
            $prtId = (int) ($match->partner_id ?? ($match->student_b_id ?? 0));
            if ($role !== 'admin' && $uid !== $reqId && $uid !== $prtId) {
                abort(403, 'Anda tidak memiliki akses ke ruang obrolan ini.');
            }

            $roomId = (int) $match->id;
            $otherId = ($reqId === $uid) ? $prtId : $reqId;
            $otherUser = User::find($otherId);
            $roomTitle = 'Chat Partner: ' . ($otherUser->name ?? 'Mahasiswa');
            $roomSubtitle = 'Jadwal: ' . ($match->matched_day ?? '-') . ' (' . ($match->matched_time_slot ?? '-') . ')';
        } else {
            $session = MentorSession::with(['mentor', 'course'])->find($id);
            if (!$session) {
                return redirect()->route('chat.index')->with('error', 'Sesi mentoring tidak ditemukan.');
            }

            $isOwnerMentor = ($role === 'mentor' && (int) $session->mentor_id === $uid);
            $isAdmin = ($role === 'admin');
            $hasRegStatus = Schema::hasColumn('session_registrations', 'status');
            $hasMentorSesCol = Schema::hasColumn('session_registrations', 'mentor_session_id');
            $isApprovedStudent = Schema::hasTable('session_registrations')
                && DB::table('session_registrations')
                    ->where('student_id', $uid)
                    ->when($hasRegStatus, fn ($q) => $q->whereIn('status', ['accepted', 'approved']))
                    ->where(function ($q) use ($id, $hasMentorSesCol) {
                        $q->where('session_id', $id);
                        if ($hasMentorSesCol) {
                            $q->orWhere('mentor_session_id', $id);
                        }
                    })
                    ->exists();

            if (!$isOwnerMentor && !$isAdmin && !$isApprovedStudent) {
                return redirect()->route('chat.index')->with('error', 'Ruang chat sesi terbuka setelah Anda terdaftar pada sesi ini.');
            }

            $roomId = (int) $session->id;
            $roomTitle = 'Diskusi Sesi: ' . ($session->topic ?? 'Sesi Mentor');
            $roomSubtitle = 'Mata Kuliah: ' . ($session->course->name ?? '-') . ' • Mentor: ' . ($session->mentor->name ?? '-');
        }

        $messages = Schema::hasTable('chat_messages')
            ? ChatMessage::with('sender')
                ->where('room_type', $type)
                ->where('room_id', $roomId)
                ->orderBy('created_at', 'asc')
                ->get()
            : collect();

        return view('chat.room', [
            'type' => $type,
            'id' => $roomId,
            'roomType' => $type,
            'roomId' => $roomId,
            'roomTitle' => $roomTitle,
            'roomSubtitle' => $roomSubtitle,
            'messages' => $messages,
        ]);
    })->name('chat.show');

    Route::post('/chat/{type}/{id}/send', function (Request $request, string $type, int $id) {
        if (!in_array($type, ['partner', 'session'], true)) {
            return redirect()->route('chat.index');
        }
        $validated = $request->validate([
            'message' => 'required|string|max:2000',
        ]);
        ChatMessage::create([
            'room_type' => $type,
            'room_id' => $id,
            'sender_id' => auth()->id(),
            'message' => trim($validated['message']),
        ]);
        return redirect()->route('chat.show', ['type' => $type, 'id' => $id]);
    })->name('chat.send');

    // Sesi Mentor & Feedback
    Route::get('/sessions', [MentorSessionController::class, 'index'])->name('sessions.index');
    Route::post('/sessions', [MentorSessionController::class, 'store'])->name('sessions.store');
    Route::post('/sessions/{session}/join', [MentorSessionController::class, 'join'])->name('sessions.join');
    Route::post('/sessions/{session}/checkin', [MentorSessionController::class, 'checkIn'])->name('sessions.checkin');
    Route::post('/sessions/registrations/{registration}/approve', function (SessionRegistration $registration) {
        $session = $registration->session;
        if (!$session || ((int) $session->mentor_id !== (int) auth()->id() && auth()->user()->role !== 'admin')) {
            abort(403);
        }
        if (Schema::hasColumn('session_registrations', 'status')) {
            $registration->update(['status' => 'approved']);
        }
        return back()->with('success', 'Pendaftaran mahasiswa disetujui.');
    })->name('sessions.registrations.approve');
    Route::post('/sessions/registrations/{registration}/reject', function (SessionRegistration $registration) {
        $session = $registration->session;
        if (!$session || ((int) $session->mentor_id !== (int) auth()->id() && auth()->user()->role !== 'admin')) {
            abort(403);
        }
        if (Schema::hasColumn('session_registrations', 'status')) {
            $registration->update(['status' => 'rejected']);
        }
        return back()->with('success', 'Pendaftaran mahasiswa ditolak.');
    })->name('sessions.registrations.reject');
    Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');

    // Admin / Kaprodi Routes
    Route::middleware([EnsureIsAdmin::class])->prefix('admin')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin.index');
        Route::post('/mentors/{user}/verify', [AdminController::class, 'verifyMentor'])->name('admin.mentors.verify');
        Route::get('/notifications', function () {
            $recentMatches = StudyMatch::with(['studentA', 'studentB', 'courseATeaches'])->latest()->take(15)->get();
            $recentSessions = MentorSession::with(['mentor', 'course'])->latest()->take(15)->get();
            return view('admin.notifications', compact('recentMatches', 'recentSessions'));
        })->name('admin.notifications');
        Route::post('/sessions/{session}/approve', function (MentorSession $session) {
            if (Schema::hasColumn('mentor_sessions', 'status')) {
                $session->status = 'approved';
                $session->save();
            }
            return back()->with('success', 'Sesi mentoring "' . $session->topic . '" telah disetujui.');
        })->name('admin.sessions.approve');
        Route::post('/sessions/{session}/reject', function (MentorSession $session) {
            if (Schema::hasColumn('mentor_sessions', 'status')) {
                $session->status = 'rejected';
                $session->save();
            }
            return back()->with('success', 'Pengajuan sesi "' . $session->topic . '" ditolak.');
        })->name('admin.sessions.reject');
        Route::post('/notifications/session/{session}/dismiss', function (MentorSession $session) {
            if (Schema::hasColumn('mentor_sessions', 'admin_notif_hidden')) {
                $session->admin_notif_hidden = true;
                $session->save();
            }
            return back()->with('success', 'Notifikasi pengajuan sesi dihapus.');
        })->name('admin.notifications.session.dismiss');
        Route::post('/notifications/clear', function () {
            if (Schema::hasColumn('mentor_sessions', 'admin_notif_hidden')) {
                MentorSession::whereIn('status', ['approved', 'rejected'])
                    ->update(['admin_notif_hidden' => true]);
            }
            return back()->with('success', 'Riwayat notifikasi berhasil dibersihkan.');
        })->name('admin.notifications.clear');
        Route::get('/mentors', function () {
            $mentorList = User::with(['masteredSkills.course'])
                ->where(fn ($q) => $q->where('role', 'mentor')->orWhere('is_verified_mentor', true))
                ->where('role', '!=', 'admin')
                ->latest()
                ->get();
            $courses = \App\Models\Course::orderBy('name')->get();
            return view('admin.mentors', compact('mentorList', 'courses'));
        })->name('admin.mentors');
        Route::post('/mentor/assign-course', function (Request $request) {
            $data = $request->validate([
                'user_id' => 'required|exists:users,id',
                'course_id' => 'required|exists:courses,id',
                'grade' => 'nullable|string|max:5',
            ]);
            \App\Models\UserSkill::updateOrCreate(
                ['user_id' => $data['user_id'], 'course_id' => $data['course_id'], 'type' => 'mastered'],
                ['grade' => $data['grade'] ?? 'A']
            );
            return back()->with('success', 'Mata kuliah ajar mentor diperbarui.');
        })->name('admin.mentor.course');
        Route::post('/users/{user}/toggle-mentor', function (User $user) {
            if ($user->role === 'admin') {
                return back()->with('error', 'Role admin tidak dapat diubah.');
            }
            $isMentor = $user->role === 'mentor' || $user->is_verified_mentor;
            $user->update([
                'role' => $isMentor ? 'student' : 'mentor',
                'is_verified_mentor' => !$isMentor,
            ]);
            return back()->with('success', 'Status mentor untuk ' . $user->name . ' diperbarui.');
        })->name('admin.mentor.toggle');
        Route::get('/mentors/create', function () {
            $courses = \App\Models\Course::orderBy('name')->get();
            return view('admin.mentors.create', compact('courses'));
        })->name('admin.mentors.create');
        Route::post('/mentors', function (Request $request) {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'nim' => 'required|string|max:50|unique:users,nim',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:6',
                'course_name' => 'nullable|string|max:255',
            ]);
            $mentor = User::create([
                'name' => $data['name'],
                'nim' => $data['nim'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'mentor',
                'is_verified_mentor' => true,
            ]);
            $courseName = trim((string) ($data['course_name'] ?? ''));
            if ($courseName !== '') {
                $course = \App\Models\Course::firstOrCreate(
                    ['name' => $courseName],
                    ['code' => 'MK' . random_int(100, 999)]
                );
                \App\Models\UserSkill::create([
                    'user_id' => $mentor->id,
                    'course_id' => $course->id,
                    'type' => 'mastered',
                    'grade' => 'A',
                ]);
            }
            return redirect()->route('admin.mentors')->with('success', 'Akun Mentor berhasil ditambahkan.');
        })->name('admin.mentors.store');
        Route::get('/users', function () {
            $studentList = User::with(['neededSkills.course'])
                ->where('role', '!=', 'admin')
                ->latest()
                ->get()
                ->reject(fn ($u) => $u->role === 'mentor' || (bool) $u->is_verified_mentor)
                ->values();
            return view('admin.users', compact('studentList'));
        })->name('admin.users');
        Route::get('/students', function () {
            $studentList = User::with(['neededSkills.course'])
                ->where('role', '!=', 'admin')
                ->latest()
                ->get()
                ->reject(fn ($u) => $u->role === 'mentor' || (bool) $u->is_verified_mentor)
                ->values();
            return view('admin.users', compact('studentList'));
        })->name('admin.students.index');
        Route::get('/students/{user}', function (User $user) {
            $user->load(['skills.course', 'availabilities']);
            $skills = $user->neededSkills->pluck('course.name')->filter()->values()->all();
            return view('admin.students.show', [
                'student' => $user,
                'user' => $user,
                'skills' => $skills,
            ]);
        })->name('admin.students.show');
    });
});
