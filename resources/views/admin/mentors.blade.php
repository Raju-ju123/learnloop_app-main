@extends('layouts.app')
@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Data Mentor Terverifikasi</h1>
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
        <a href="{{ route('student.profile.edit') }}" class="text-xs font-extrabold text-[#1677D2] hover:underline shrink-0">
            Edit Biodata Profil &rarr;
        </a>
    @endif
</div>
            <p class="text-xs text-slate-500 mt-0.5">Kelola akun mentor aktif, tautan mata kuliah ajar, dan status peran mentor.</p>
        </div>
        <a href="{{ route('admin.index') }}" class="btn-3d bg-slate-800 text-white px-4 py-2 rounded-xl text-xs font-extrabold">&larr; Kembali ke Dashboard Admin</a>
    </div>
    <div class="card-3d p-6 space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-extrabold text-slate-900">Daftar Mentor Aktif</h2>
            <span class="text-[10px] font-extrabold uppercase bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full">
                {{ ($mentorList ?? collect())->count() }} Mentor
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-200 text-[10px] font-extrabold uppercase text-slate-500 bg-slate-50">
                        <th class="py-2.5 px-3">Nama &amp; NIM</th>
                        <th class="py-2.5 px-3">Email</th>
                        <th class="py-2.5 px-3">Mata Kuliah Ajar</th>
                        <th class="py-2.5 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($mentorList ?? [] as $m)
                        @php $mkAjar = $m->masteredSkills ?? collect(); @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3 px-3">
                                <p class="font-extrabold text-slate-900">{{ $m->name }}</p>
                                <p class="text-[11px] text-slate-500">NIM {{ $m->nim ?? '-' }}</p>
                            </td>
                            <td class="py-3 px-3 text-slate-600">{{ $m->email }}</td>
                            <td class="py-3 px-3">
                                @if($mkAjar->isNotEmpty())
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($mkAjar as $sk)
                                            <span class="inline-flex items-center gap-1 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 px-2 py-0.5 rounded">
                                                {{ $sk->course->name ?? 'MK' }}
                                                
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-slate-400 italic">Belum ditautkan MK</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-right">
                                <form method="POST" action="{{ route('admin.mentor.toggle', $m) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-amber-100 hover:bg-amber-200 text-amber-900 font-bold px-2.5 py-1 rounded-lg text-[11px] cursor-pointer">
                                        Hapus Sesi Mentoring
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-6 text-center text-slate-400">Belum ada akun mentor terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection