@extends('layouts.app')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <span class="inline-block text-xs font-bold uppercase tracking-wider text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full mb-2">
            1-on-1 Peer Study Engine
        </span>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">Cari Partner Belajar</h1>
        <p class="text-sm text-slate-500 mt-1">
            Sistem mencocokkan saling-ajar mata kuliah serta irisan jadwal luang minimal 60 menit. Jika belum ada pasangan cocok, tersedia jalur cadangan sesi mentor.
        </p>
    </div>
    <a href="{{ route('dashboard') }}" class="self-start sm:self-auto px-4 py-2.5 rounded-xl text-xs font-bold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 transition">
        &larr; Kembali ke Dashboard
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-sm mb-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div class="space-y-1.5">
            <h2 class="text-lg font-extrabold text-slate-900">Jalankan Pencocokan Otomatis</h2>
            <p class="text-xs text-slate-500 max-w-2xl">
                Pastikan Anda sudah mendaftarkan mata kuliah yang dikuasai (<em>mastered</em>), mata kuliah yang ingin dipelajari (<em>needed</em>), dan slot ketersediaan waktu di menu <strong>Skill & Jadwal</strong>.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a href="{{ route('profile.skills.edit') }}" class="px-4 py-2.5 rounded-xl text-xs font-bold text-indigo-700 bg-indigo-50 hover:bg-indigo-100 border border-indigo-200/70 transition">
                Atur Skill & Jadwal
            </a>
            <form method="POST" action="{{ route('matching.find') }}">
                @csrf
                <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition cursor-pointer">
                    Cari Partner Sekarang
                </button>
            </form>
        </div>
    </div>
</div>

@if($result)
    @if(($result['status'] ?? null) === 'matched' && isset($result['match']))
        @php
            $match = $result['match'];
            $currentUserId = (int) auth()->id();
            $isStudentA = (int) $match->student_a_id === $currentUserId;
            $partner = $isStudentA ? $match->studentB : $match->studentA;
            $myTeaches = $isStudentA ? $match->courseATeaches : $match->courseBTeaches;
            $partnerTeaches = $isStudentA ? $match->courseBTeaches : $match->courseATeaches;
        @endphp

        <div class="bg-white rounded-2xl border-2 border-emerald-200 p-6 sm:p-8 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-5 border-b border-slate-100">
                <div>
                    <span class="inline-block text-[11px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200 px-3 py-1 rounded-full mb-2">
                        Partner Belajar Ditemukan
                    </span>
                    <h3 class="text-xl font-extrabold text-slate-900">{{ $partner->name }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">NIM {{ $partner->nim }} · Status Match: <strong class="uppercase text-slate-700">{{ $match->status }}</strong></p>
                </div>

                @if($match->status === 'pending')
                    <form method="POST" action="{{ route('matching.accept', $match) }}">
                        @csrf
                        <button type="submit" class="px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm transition cursor-pointer">
                            Terima Match
                        </button>
                    </form>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-5">
                <div class="rounded-xl bg-emerald-50/70 border border-emerald-200/80 p-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Anda Mengajar</p>
                    <p class="text-sm font-extrabold text-slate-900 mt-1">{{ $myTeaches->name ?? 'Mata Kuliah' }}</p>
                </div>

                <div class="rounded-xl bg-indigo-50/70 border border-indigo-200/80 p-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-indigo-700">Partner Mengajar</p>
                    <p class="text-sm font-extrabold text-slate-900 mt-1">{{ $partnerTeaches->name ?? 'Mata Kuliah' }}</p>
                </div>

                <div class="rounded-xl bg-slate-50 border border-slate-200 p-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Jadwal Cocok</p>
                    <p class="text-sm font-extrabold text-slate-900 mt-1">
                        {{ $match->matched_day }}, {{ substr($match->matched_time_slot, 0, 13) }}
                    </p>
                </div>
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-slate-100 text-xs text-slate-500">
                <span>Setelah berstatus <strong>ACCEPTED</strong>, ruang chat privat otomatis aktif di Dashboard untuk koordinasi lokasi belajar.</span>
                <a href="{{ route('dashboard') }}" class="font-bold text-indigo-600 hover:underline">
                    Buka di Dashboard &rarr;
                </a>
            </div>
        </div>
    @elseif(($result['status'] ?? null) === 'incomplete_profile')
        <div class="bg-white rounded-2xl border border-rose-200 p-6 sm:p-8 shadow-sm">
            <span class="inline-block text-[11px] font-bold uppercase tracking-wider bg-rose-50 text-rose-700 border border-rose-200 px-3 py-1 rounded-full mb-2">
                Profil Belum Lengkap
            </span>
            <h3 class="text-lg font-extrabold text-slate-900">Lengkapi Keahlian &amp; Jadwal Luang Terlebih Dahulu</h3>
            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                {{ $result['message'] ?? 'Lengkapi mata kuliah yang dikuasai, dibutuhkan, dan jadwal luang terlebih dahulu.' }}
            </p>
            <div class="mt-5">
                <a href="{{ route('profile.skills.edit') }}" class="inline-block px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 transition">
                    Atur Skill &amp; Jadwal Sekarang
                </a>
            </div>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-amber-200 p-6 sm:p-8 shadow-sm">
            <span class="inline-block text-[11px] font-bold uppercase tracking-wider bg-amber-50 text-amber-800 border border-amber-200 px-3 py-1 rounded-full mb-2">
                Jalur Cadangan Sesi Mentor
            </span>
            <h3 class="text-lg font-extrabold text-slate-900">Belum Ada Pasangan 1-on-1 yang Cocok Saat Ini</h3>
            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                {{ $result['message'] ?? 'Belum ditemukan pasangan belajar yang saling melengkapi skill dan memiliki irisan jadwal luang minimal 60 menit. Anda dapat mengikuti sesi mentor terverifikasi atau memperbarui jadwal luang.' }}
            </p>

            @if(!empty($result['fallback_sessions']) && count($result['fallback_sessions']) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-5">
                    @foreach($result['fallback_sessions'] as $session)
                        <div class="border border-slate-200 rounded-xl p-4 bg-slate-50/50 flex flex-col justify-between gap-3">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <span class="text-[11px] font-bold bg-indigo-50 text-indigo-700 px-2.5 py-0.5 rounded-md">
                                        {{ $session->course->name ?? 'Mata Kuliah' }}
                                    </span>
                                    <span class="text-xs font-bold text-emerald-700">
                                        Sisa {{ $session->remainingQuota() }}/{{ $session->max_quota }} kursi
                                    </span>
                                </div>
                                <p class="font-bold text-sm text-slate-900">{{ $session->topic }}</p>
                                <p class="text-xs text-slate-500 mt-1">Lokasi: {{ $session->location }}</p>
                            </div>
                            <div class="flex items-center justify-between pt-2 border-t border-slate-200/70 text-xs text-slate-500">
                                <span>{{ $session->session_date }} · {{ substr($session->start_time, 0, 5) }}-{{ substr($session->end_time, 0, 5) }}</span>
                                <a href="{{ route('sessions.index') }}" class="font-bold text-indigo-600 hover:underline">Daftar Sesi &rarr;</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <a href="{{ route('sessions.index') }}" class="px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 transition">
                    Lihat Semua Sesi Mentor
                </a>
                <a href="{{ route('profile.skills.edit') }}" class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">
                    Tambah Slot Jadwal Luang
                </a>
            </div>
        </div>
    @endif
@endif
@endsection