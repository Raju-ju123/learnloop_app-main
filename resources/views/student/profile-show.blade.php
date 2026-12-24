@extends('layouts.app')
@section('content')
@php
    $parts = preg_split('/\s+/', trim($user->name ?? 'User'));
    $initials = strtoupper(substr($parts[0] ?? 'U', 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : substr($parts[0] ?? 'U', 1, 1)));
    $skills = array_filter(array_map('trim', explode(',', $user->keahlian ?? '')));
@endphp
<div class="max-w-2xl">
    <div class="flex items-center justify-between mb-5">
        <div>
            <h1 class="text-xl font-extrabold text-slate-800">Profil Saya</h1>
            <p class="text-xs text-slate-500">Biodata yang dipakai buat pencocokan partner belajar.</p>
        </div>
        <a href="{{ route('student.profile.edit') }}" class="btn-3d bg-[#1677D2] hover:bg-[#0F5FB0] border-b-4 border-[#0B4A8C] text-white text-xs font-bold px-4 py-2 rounded-xl">Edit Profil</a>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-br from-[#1677D2] to-[#0F172A] p-6 flex items-center gap-4">
            <div style="width:72px;height:72px;border-radius:9999px;" class="bg-white/15 border-2 border-sky-200/70 flex items-center justify-center shrink-0">
                <span class="text-2xl font-extrabold text-white select-none">{{ $initials }}</span>
            </div>
            <div>
                <p class="text-lg font-extrabold text-white leading-tight">{{ $user->name }}</p>
                <p class="text-xs font-bold text-sky-100 mt-1">NIM {{ $user->nim ?? '-' }}</p>
            </div>
        </div>
        <dl class="divide-y divide-slate-100 text-sm">
            <div class="flex justify-between gap-4 px-6 py-3">
                <dt class="font-bold text-slate-500">Program Studi</dt>
                <dd class="font-semibold text-slate-800 text-right">{{ $user->prodi ?: '-' }}</dd>
            </div>
            <div class="flex justify-between gap-4 px-6 py-3">
                <dt class="font-bold text-slate-500">Semester</dt>
                <dd class="font-semibold text-slate-800 text-right">{{ $user->semester ?: '-' }}</dd>
            </div>
            <div class="flex justify-between gap-4 px-6 py-3">
                <dt class="font-bold text-slate-500">Email</dt>
                <dd class="font-semibold text-slate-800 text-right">{{ $user->email ?? '-' }}</dd>
            </div>
            <div class="px-6 py-3">
                <dt class="font-bold text-slate-500 mb-2">Keahlian</dt>
                <dd class="flex flex-wrap gap-2">
                    @forelse($skills as $s)
                        <span class="text-[11px] font-bold px-3 py-1 rounded-full bg-sky-50 text-sky-700 border border-sky-200">{{ $s }}</span>
                    @empty
                        <span class="text-slate-400 text-xs">Belum diisi</span>
                    @endforelse
                </dd>
            </div>
        </dl>
    </div>
</div>
@endsection