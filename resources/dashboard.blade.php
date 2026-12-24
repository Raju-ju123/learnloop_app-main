@extends('layouts.app')

@section('content')
<div class="rounded-2xl bg-gradient-to-r from-indigo-600 via-indigo-700 to-violet-700 text-white p-6 sm:p-8 mb-8 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-6">
    <div>
        <span class="inline-block text-xs font-bold uppercase tracking-wider bg-white/15 px-3 py-1 rounded-full mb-3">
            Peer-to-Peer Campus Learning
        </span>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Halo, {{ $user->name }}!</h1>
        <p class="text-indigo-100 text-sm mt-1.5 max-w-xl">
            Temukan pasangan belajar yang saling melengkapi keahlian dan cocok jadwalnya, atau bergabung ke sesi mentor terverifikasi.
        </p>
    </div>
    <form method="POST" action="{{ route('matching.find') }}" class="shrink-0">
        @csrf
        <button type="submit" class="w-full md:w-auto bg-white text-indigo-700 hover:bg-indigo-50 px-5 py-3 rounded-xl text-sm font-bold shadow-sm transition cursor-pointer">
            Cari Partner Belajar Sekarang
        </button>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Profil Akademik</span>
                <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded">PROFIL</span>
            </div>
            <p class="mt-3 text-2xl font-extrabold text-slate-900">{{ $user->skills->count() }} Mata Kuliah</p>
            <p class="text-xs text-slate-500 mt-1">{{ $user->availabilities->count() }} slot jadwal luang terdaftar</p>
        </div>
        <a href="{{ route('profile.skills.edit') }}" class="mt-4 inline-flex items-center text-xs font-bold text-indigo-600 hover:text-indigo-800">
            Atur Skill & Jadwal &rarr;
        </a>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Study Match Aktif</span>
                <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded">1-ON-1</span>
            </div>
            <p class="mt-3 text-2xl font-extrabold text-slate-900">{{ $matches->count() }} Koneksi</p>
            <p class="text-xs text-slate-500 mt-1">Pencocokan 1-on-1 berbasis irisan jadwal >= 60 menit</p>
        </div>
        <a href="{{ route('matching.index') }}" class="mt-4 inline-flex items-center text-xs font-bold text-emerald-600 hover:text-emerald-800">
            Buka Mesin Matching &rarr;
        </a>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Rating Anda</span>
                <span class="text-xs font-bold text-amber-600 bg-amber-50 px-2 py-0.5 rounded">ANONIM</span>
            </div>
            <p class="mt-3 text-2xl font-extrabold text-amber-500">
                {{ $averageRating ? number_format($averageRating, 1) . ' / 5.0' : 'Belum Ada' }}
            </p>
            <p class="text-xs text-slate-500 mt-1">Komentar tertulis terlindungi khusus Admin/Kaprodi</p>
        </div>
        <span class="mt-4 text-[11px] font-semibold text-slate-400">Privasi Anonim Aktif</span>
    </div>
</div>

<div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm mb-8">
    <div class="flex items-center justify-between mb-5">
        <div>
            <h2 class="text-lg font-extrabold text-slate-900">Riwayat & Status Study Match</h2>
            <p class="text-xs text-slate-500">Konfirmasi jadwal temu, koordinasi via chat privat, selesaikan sesi, dan kirim evaluasi anonim.</p>
        </div>
    </div>

    @forelse($matches as $match)
        @php
            $isStudentA = (int) $match->student_a_id === (int) $user->id;
            $partner = $isStudentA ? $match->studentB : $match->studentA;
            $myTeaches = $isStudentA ? $match->courseATeaches : $match->courseBTeaches;
            $partnerTeaches = $isStudentA ? $match->courseBTeaches : $match->courseATeaches;

            $badgeClass = match($match->status) {
                'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
                'accepted' => 'bg-blue-50 text-blue-700 border-blue-200',
                'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                default => 'bg-slate-100 text-slate-700 border-slate-200',
            };
        @endphp
        <div class="rounded-xl border border-slate-200 p-5 mb-4 last:mb-0 hover:border-indigo-200 transition bg-slate-50/40">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div class="space-y-2.5">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="font-bold text-base text-slate-900">{{ $partner->name }}</span>
                        <span class="text-xs font-medium text-slate-500 bg-white border border-slate-200 px-2 py-0.5 rounded-md">NIM {{ $partner->nim }}</span>
                        <span class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full border {{ $badgeClass }}">
                            {{ $match->status }}
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span class="bg-emerald-50 text-emerald-800 border border-emerald-200 px-2.5 py-1 rounded-lg font-medium">
                            Anda mengajar: <strong>{{ $myTeaches->name }}</strong>
                        </span>
                        <span class="text-slate-400 font-bold">&lt;-&gt;</span>
                        <span class="bg-indigo-50 text-indigo-800 border border-indigo-200 px-2.5 py-1 rounded-lg font-medium">
                            Partner mengajar: <strong>{{ $partnerTeaches->name }}</strong>
                        </span>
                    </div>

                    <p class="text-xs text-slate-500">
                        Jadwal Cocok: <strong class="text-slate-700">{{ $match->matched_day }}, {{ substr($match->matched_time_slot, 0, 13) }}</strong>
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @if($match->status === 'pending')
                        <form method="POST" action="{{ route('matching.accept', $match) }}">
                            @csrf
                            <button class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-xs font-bold shadow-sm transition">
                                Terima Match
                            </button>
                        </form>
                    @elseif($match->status === 'accepted')
                        <form method="POST" action="{{ route('matching.complete', $match) }}">
                            @csrf
                            <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-xs font-bold shadow-sm transition">
                                Tandai Selesai
                            </button>
                        </form>
                    @elseif($match->status === 'completed')
                        <form method="POST" action="{{ route('feedback.store') }}" class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                            @csrf
                            <input type="hidden" name="target_type" value="match">
                            <input type="hidden" name="target_id" value="{{ $match->id }}">
                            <input type="hidden" name="recipient_user_id" value="{{ $partner->id }}">
                            <select name="rating" class="border border-slate-300 bg-white rounded-xl px-2.5 py-2 text-xs font-semibold">
                                <option value="5">5 / 5</option>
                                <option value="4">4 / 5</option>
                                <option value="3">3 / 5</option>
                                <option value="2">2 / 5</option>
                                <option value="1">1 / 5</option>
                            </select>
                            <input type="text" name="comment" placeholder="Komentar anonim untuk Kaprodi..." class="border border-slate-300 bg-white rounded-xl px-3 py-2 text-xs min-w-[200px]">
                            <button class="bg-amber-500 hover:bg-amber-600 text-white px-3.5 py-2 rounded-xl text-xs font-bold shadow-sm transition">
                                Kirim Feedback
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            @if($match->status === 'accepted')
                <div class="mt-4 pt-4 border-t border-slate-200/80">
                    <div class="flex items-center justify-between mb-2.5">
                        <span class="text-xs font-bold text-slate-700">Ruang Koordinasi Privat (Privasi Terjaga)</span>
                        <span class="text-[11px] text-slate-400">Hanya dapat diakses oleh Anda & {{ $partner->name }}</span>
                    </div>

                    <div class="bg-white border border-slate-200 rounded-xl p-3 max-h-48 overflow-y-auto space-y-2 mb-3">
                        @forelse($match->messages as $msg)
                            @php $isMe = (int) $msg->sender_id === (int) $user->id; @endphp
                            <div class="flex flex-col {{ $isMe ? 'items-end' : 'items-start' }}">
                                <div class="max-w-[80%] px-3 py-2 rounded-xl text-xs {{ $isMe ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-800' }}">
                                    <p class="font-semibold text-[10px] opacity-80 mb-0.5">
                                        {{ $isMe ? 'Anda' : $msg->sender->name }} · {{ $msg->created_at->format('H:i') }}
                                    </p>
                                    <p>{{ $msg->message }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 text-center py-3">
                                Belum ada pesan. Mulai obrolan untuk menyepakati lokasi belajar di kampus.
                            </p>
                        @endforelse
                    </div>

                    <form method="POST" action="{{ route('matching.messages.store', $match) }}" class="flex items-center gap-2">
                        @csrf
                        <input type="text" name="message" required maxlength="1000"
                               placeholder="Tulis pesan koordinasi (misal: Ketemu di Perpus Lt.2 jam 15.00)..."
                               class="flex-1 border border-slate-300 bg-white rounded-xl px-3.5 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-xs font-bold shadow-sm transition">
                            Kirim
                        </button>
                    </form>
                </div>
            @endif
        </div>
    @empty
        <div class="text-center py-10 px-4 border-2 border-dashed border-slate-200 rounded-xl">
            <p class="text-sm font-semibold text-slate-700">Belum ada riwayat Study Match</p>
            <p class="text-xs text-slate-500 mt-1">Pastikan Skill & Jadwal sudah diisi, lalu klik tombol "Cari Partner Belajar Sekarang".</p>
        </div>
    @endforelse
</div>

@if(isset($upcomingSessions) && $upcomingSessions->isNotEmpty())
<div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-lg font-extrabold text-slate-900">Sesi Mentor Terverifikasi Terdekat</h2>
            <p class="text-xs text-slate-500">Jalur cadangan kelompok kecil (80% praktik & bedah soal, 20% teori).</p>
        </div>
        <a href="{{ route('sessions.index') }}" class="text-xs font-bold text-indigo-600 hover:underline">Lihat Semua &rarr;</a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($upcomingSessions as $session)
            <div class="border border-slate-200 rounded-xl p-4 hover:border-indigo-200 transition flex flex-col justify-between gap-3">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <span class="text-[11px] font-bold bg-indigo-50 text-indigo-700 px-2.5 py-0.5 rounded-md">{{ $session->course->name }}</span>
                        <span class="text-xs font-bold text-emerald-700">Sisa {{ $session->remainingQuota() }}/{{ $session->max_quota }} kursi</span>
                    </div>
                    <p class="font-bold text-sm text-slate-900">{{ $session->topic }}</p>
                    <p class="text-xs text-slate-500 mt-1">Lokasi: {{ $session->location }}</p>
                </div>
                <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-xs text-slate-500">
                    <span>{{ $session->session_date }} · {{ substr($session->start_time, 0, 5) }}-{{ substr($session->end_time, 0, 5) }}</span>
                    <a href="{{ route('sessions.index') }}" class="font-bold text-indigo-600 hover:underline">Detail &rarr;</a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif
@endsection