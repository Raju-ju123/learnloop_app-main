@extends('layouts.app')
@section('content')
@php
    $skillsList = $masteredSkills ?? collect();
    $sessionsList = $mySessions ?? collect();
    $totalRegsCount = 0;
    foreach ($sessionsList as $ses) {
        $totalRegsCount += $ses->registrations ? $ses->registrations->count() : 0;
    }
    $ratingText = isset($avgRating) && $avgRating ? number_format((float) $avgRating, 1) : '5.0';
    $notifUrl = \Illuminate\Support\Facades\Route::has('mentor.notifications')
        ? route('mentor.notifications')
        : route('dashboard');
@endphp
<div class="max-w-[1400px] mx-auto space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#14213D]">Dashboard Mentor</h1>
@php
    $uMatch = auth()->user();
    $uTokens = function_exists('learnloop_extract_user_tokens') ? learnloop_extract_user_tokens($uMatch) : [];
@endphp
<div class="mb-5 p-4 rounded-2xl bg-sky-50/80 border border-sky-200/80 flex flex-wrap items-center justify-between gap-3">
    <div class="text-xs">
        <span class="font-extrabold text-[#14213D]">Pencocokan Berbasis Biodata Profil Anda:</span>
        @if(!empty($uMatch->skills_summary) || !empty($uMatch->prodi) || !empty($uMatch->semester))
            <span class="text-slate-600">
                {{ $uMatch->prodi ? 'Prodi/Kelas: ' . $uMatch->prodi . ' • ' : '' }}
                {{ $uMatch->semester ? $uMatch->semester . ' • ' : '' }}
                {{ $uMatch->skills_summary ? 'Keahlian/MK: ' . $uMatch->skills_summary : '' }}
            </span>
        @else
            <span class="text-amber-700 font-semibold">Biodata keahlian/prodi/semester masih kosong — lengkapi di Edit Profil agar hasil makin presisi.</span>
        @endif
    </div>
    @if(\Illuminate\Support\Facades\Route::has('student.profile.edit'))
    @endif
</div>
            <p class="text-xs text-slate-500 mt-1">NIM {{ auth()->user()->nim ?? '-' }} &bull; Selamat datang di LearnLoop Portal Akademik</p>
        </div>
        <span class="text-xs font-extrabold bg-[#1677D2]/10 text-[#1677D2] px-4 py-2 rounded-xl border border-[#1677D2]/20">
            Data Real-Time
        </span>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <div class="card-3d p-5 space-y-1">
            <p class="text-xs font-bold text-slate-500">MK Terverifikasi</p>
            <p class="text-3xl font-extrabold text-[#14213D]">{{ str_pad((string) $skillsList->count(), 2, '0', STR_PAD_LEFT) }}</p>
            <p class="text-[11px] text-slate-400">Ringkasan data</p>
        </div>
        <div class="card-3d p-5 space-y-1">
            <p class="text-xs font-bold text-slate-500">Sesi Dibuka</p>
            <p class="text-3xl font-extrabold text-[#1677D2]">{{ str_pad((string) $sessionsList->count(), 2, '0', STR_PAD_LEFT) }}</p>
            <p class="text-[11px] text-slate-400">Ringkasan data</p>
        </div>
        <div class="card-3d p-5 space-y-1">
            <p class="text-xs font-bold text-slate-500">Pendaftar User</p>
            <p class="text-3xl font-extrabold text-[#14213D]">{{ str_pad((string) $totalRegsCount, 2, '0', STR_PAD_LEFT) }}</p>
            <p class="text-[11px] text-slate-400">Ringkasan data</p>
        </div>
        <div class="card-3d p-5 space-y-1">
            <p class="text-xs font-bold text-slate-500">Rating Mentor</p>
            <p class="text-3xl font-extrabold text-[#1677D2]">&#9733; {{ $ratingText }}</p>
            <p class="text-[11px] text-slate-400">Ringkasan data</p>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <a href="{{ $notifUrl }}" class="card-3d p-6 hover:border-[#1677D2]/40 transition flex items-center justify-between gap-4 group">
            <div>
                <h2 class="text-base font-extrabold text-[#14213D] group-hover:text-[#1677D2]">Notifikasi</h2>
                <p class="text-xs text-slate-500 mt-1">Penerimaan pendaftar user &amp; verifikasi dari Admin</p>
            </div>
            <span class="text-xs font-extrabold bg-[#1677D2]/10 text-[#1677D2] px-3.5 py-2 rounded-xl shrink-0">Buka &rarr;</span>
        </a>
        <a href="{{ route('sessions.index') }}" class="card-3d p-6 hover:border-[#1677D2]/40 transition flex items-center justify-between gap-4 group">
            <div>
                <h2 class="text-base font-extrabold text-[#14213D] group-hover:text-[#1677D2]">Kelola Sesi Mentoring</h2>
                <p class="text-xs text-slate-500 mt-1">Buka sesi baru, atur jadwal &amp; kuota peserta</p>
            </div>
            <span class="text-xs font-extrabold bg-[#1677D2] text-white px-3.5 py-2 rounded-xl shrink-0">Kelola &rarr;</span>
        </a><a href="{{ route('mentor.profile.edit') }}" class="card-3d p-5 flex items-center justify-between gap-4 hover:border-[#1677D2] transition">
    <div>
        <h3 class="text-base font-extrabold text-[#14213D]">Edit Profil Mentor</h3>
        <p class="text-xs text-slate-500 mt-1">Ubah nama, NIM, email, bio bimbingan, atau password akun Anda</p>
    </div>
    <span class="btn-3d bg-[#4F46E5] text-white px-4 py-2 text-xs font-extrabold shrink-0">Edit &rarr;</span>
</a><a href="{{ route('chat.index') }}" class="card-3d p-5 flex items-center justify-between gap-4 hover:border-[#1677D2] transition">
    <div>
        <h3 class="text-base font-extrabold text-[#14213D]">Chat Diskusi Sesi</h3>
        <p class="text-xs text-slate-500 mt-1">Pesan &amp; koordinasi jadwal dengan peserta yang sudah disetujui</p>
    </div>
    <span class="btn-3d bg-[#1677D2] text-white px-4 py-2 text-xs font-extrabold shrink-0">Buka Chat &rarr;</span>
</a>
    </div>
</div>
@endsection