@extends('layouts.app')

@section('content')
<div class="space-y-8">
    @if(auth()->user()->is_verified_mentor || auth()->user()->role === 'admin')
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">Buka Sesi Mentoring Baru</h2>
                <p class="text-xs text-slate-500">Sesi kelompok kecil terkurasi untuk mata kuliah yang Anda kuasai (nilai ≥ A-).</p>
            </div>
            <span class="text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200 px-3 py-1 rounded-full">
                Format: 80% Praktik · 20% Teori
            </span>
        </div>

        <form method="POST" action="{{ route('sessions.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Mata Kuliah</label>
                <select name="course_id" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm bg-white">
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" {{ (int) old('course_id') === (int) $course->id ? 'selected' : '' }}>{{ $course->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Topik Praktik</label>
                <input type="text" name="topic" value="{{ old('topic') }}" placeholder="Contoh: Bedah Studi Kasus SQL Join" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Lokasi (Input Manual)</label>
                <input type="text" name="location" value="{{ old('location') }}" placeholder="Contoh: Perpustakaan Lt.2 Meja B" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Tanggal Sesi</label>
                <input type="date" name="session_date" value="{{ old('session_date') }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Jam Mulai – Selesai</label>
                <div class="flex items-center gap-2">
                    <input type="time" name="start_time" value="{{ old('start_time') }}" class="w-1/2 border border-slate-300 rounded-xl px-3 py-2.5 text-sm" required>
                    <input type="time" name="end_time" value="{{ old('end_time') }}" class="w-1/2 border border-slate-300 rounded-xl px-3 py-2.5 text-sm" required>
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Kuota Maksimal</label>
                <input type="number" name="max_quota" value="{{ old('max_quota', 5) }}" min="1" max="20" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm" required>
            </div>
            <div class="md:col-span-3 flex justify-end pt-2">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm transition">
                    + Publikasikan Sesi
                </button>
            </div>
        </form>
    </div>
    @endif

    <div>
        <div class="mb-4">
            <h1 class="text-2xl font-extrabold text-slate-900">Katalog Sesi Mentor Terverifikasi</h1>
            <p class="text-sm text-slate-500">Daftar ke sesi praktik kelompok kecil, lakukan check-in saat hadir, dan beri rating anonim.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach($sessions as $session)
                @php
                    $myReg = $session->registrations->where('student_id', auth()->id())->first();
                    $isOwnSession = (int) $session->mentor_id === (int) auth()->id();
                    $remaining = $session->remainingQuota();
                    $filled = $session->max_quota - $remaining;
                    $percent = $session->max_quota > 0 ? min(100, round(($filled / $session->max_quota) * 100)) : 0;
                @endphp
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex flex-col justify-between gap-4 hover:border-indigo-200 transition">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-xs font-bold bg-indigo-50 text-indigo-700 px-2.5 py-1 rounded-lg">{{ $session->course->name }}</span>
                            <span class="text-[11px] font-bold bg-emerald-50 text-emerald-700 px-2.5 py-0.5 rounded-full">80% Praktik</span>
                        </div>

                        <h3 class="font-extrabold text-base text-slate-900 leading-snug">{{ $session->topic }}</h3>
                        <p class="text-xs text-slate-600 mt-1.5">👤 Mentor: <strong>{{ $session->mentor->name }}</strong></p>
                        <p class="text-xs text-slate-600 mt-0.5">📍 Lokasi: <strong>{{ $session->location }}</strong></p>
                        <p class="text-xs text-slate-500 mt-0.5">🗓 {{ $session->session_date }} · {{ substr($session->start_time, 0, 5) }} – {{ substr($session->end_time, 0, 5) }}</p>

                        <div class="mt-4">
                            <div class="flex justify-between text-[11px] font-bold mb-1">
                                <span class="text-slate-500">Kapasitas Peserta</span>
                                <span class="{{ $remaining > 0 ? 'text-indigo-600' : 'text-rose-600' }}">
                                    {{ $filled }}/{{ $session->max_quota }} terisi (Sisa {{ $remaining }})
                                </span>
                            </div>
                            <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full bg-indigo-600 rounded-full" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100">
                        @if($isOwnSession)
                            <span class="inline-block text-xs font-bold bg-slate-100 text-slate-600 px-3 py-1.5 rounded-lg">Sesi Anda (Mentor)</span>
                        @elseif(!$myReg)
                            <form method="POST" action="{{ route('sessions.join', $session) }}">
                                @csrf
                                <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 rounded-xl text-xs font-bold shadow-sm transition disabled:opacity-50" {{ $remaining <= 0 ? 'disabled' : '' }}>
                                    {{ $remaining > 0 ? 'Daftar ke Sesi Ini' : 'Kuota Penuh' }}
                                </button>
                            </form>
                        @elseif(!$myReg->checked_in)
                            <form method="POST" action="{{ route('sessions.checkin', $session) }}">
                                @csrf
                                <button class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-2.5 rounded-xl text-xs font-bold shadow-sm transition">
                                    ✓ Check-In Kehadiran Sekarang
                                </button>
                            </form>
                        @else
                            <div class="space-y-2.5">
                                <span class="inline-block text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 px-3 py-1 rounded-lg">
                                    ✓ Kehadiran Tervalidasi
                                </span>
                                <form method="POST" action="{{ route('feedback.store') }}" class="flex items-center gap-2">
                                    @csrf
                                    <input type="hidden" name="target_type" value="session">
                                    <input type="hidden" name="target_id" value="{{ $session->id }}">
                                    <input type="hidden" name="recipient_user_id" value="{{ $session->mentor_id }}">
                                    <select name="rating" class="border border-slate-300 rounded-xl px-2 py-1.5 text-xs font-bold">
                                        <option value="5">5 ★</option>
                                        <option value="4">4 / 5</option>
                                        <option value="3">3 ★</option>
                                        <option value="2">2 ★</option>
                                        <option value="1">1 ★</option>
                                    </select>
                                    <input type="text" name="comment" placeholder="Komentar anonim untuk Kaprodi..." class="border border-slate-300 rounded-xl px-3 py-1.5 text-xs flex-1 min-w-0">
                                    <button class="bg-amber-500 hover:bg-amber-600 text-white px-3 py-1.5 rounded-xl text-xs font-bold">
                                        Kirim
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection