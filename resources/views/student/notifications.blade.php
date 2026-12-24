@extends('layouts.app')
@section('content')
<div class="max-w-[1400px] mx-auto space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#14213D]">Notifikasi Belajar &amp; Kerja Sama</h1>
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
            <p class="text-xs text-slate-500 mt-1">Persetujuan kerja sama dari Partner 1-on-1 dan ACC sesi dari Mentor Kampus</p>
        </div>
        <div class="flex items-center gap-2.5">
            <form method="POST" action="{{ route('student.notifications.clear') }}">
                @csrf
                <button type="submit" class="btn-3d bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 px-4 py-2 text-xs font-extrabold transition cursor-pointer">
                    Hapus Riwayat Selesai
                </button>
            </form>
            <a href="{{ route('dashboard') }}" class="btn-3d bg-white hover:bg-slate-50 text-[#14213D] border border-slate-200 px-4 py-2 text-xs font-extrabold">
                &larr; Kembali ke Dashboard
            </a>
<a href="{{ route('student.profile.edit') }}" class="flex items-center justify-between gap-3 px-4 py-2.5 rounded-xl text-xs font-extrabold transition {{ request()->routeIs('student.profile.*') ? 'bg-[#1677D2] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
    <span class="flex items-center gap-3">
        <span>✏️</span>
        <span>Edit Profil</span>
    </span>
</a>
        </div>
    </div>
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-extrabold">
            {{ session('success') }}
        </div>
    @endif
    <!-- Bagian 1: Permintaan & Persetujuan Kerja Sama Partner -->
    <div class="card-3d p-6 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-extrabold text-[#14213D]">Notifikasi Partner Study Match (1-on-1)</h2>
                <p class="text-xs text-slate-500">Permintaan kerja sama belajar yang masuk maupun yang telah disetujui partner</p>
            </div>
            <a href="{{ route('student.partners') }}" class="text-xs font-extrabold text-[#1677D2] hover:underline">+ Cari Partner Baru &rarr;</a>
        </div>
        <div class="space-y-3">
            @forelse($partnerNotifs as $pm)
                @php
                    $isIncoming = (int)($pm->partner_id ?? $pm->student_b_id) === (int)auth()->id();
                    $otherUser = $isIncoming ? ($pm->requester ?? $pm->studentA) : ($pm->partner ?? $pm->studentB);
                    $st = $pm->status ?? 'pending';
                    $isAcc = in_array($st, ['accepted', 'approved']);
                    $isRej = $st === 'rejected';
                    $badgeText = $isAcc ? 'Disetujui (Partner Aktif)' : ($isRej ? 'Ditolak' : ($isIncoming ? 'Permintaan Masuk' : 'Menunggu ACC Partner'));
                    $badgeTone = $isAcc ? 'bg-emerald-100 text-emerald-800' : ($isRej ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800');
                @endphp
                <div class="p-4 rounded-xl bg-[#F4F7FC] border border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <p class="text-xs font-extrabold text-[#14213D]">
                                {{ $isIncoming ? 'Ajakan Belajar dari ' : 'Pengajuan Partner ke ' }}{{ $otherUser->name ?? 'Mahasiswa' }}
                                <span class="font-normal text-slate-500">(NIM {{ $otherUser->nim ?? '-' }})</span>
                            </p>
                            <span class="text-[10px] font-extrabold px-2.5 py-0.5 rounded-full {{ $badgeTone }}">{{ $badgeText }}</span>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1">Topik / Mata Kuliah: <span class="font-bold text-slate-700">{{ $pm->topic ?? 'Belajar Bersama' }}</span></p>
                    </div>
                    <div class="flex items-center gap-2">
                        @if($isIncoming && $st === 'pending')
                            <a href="{{ route('chat.show', ['type' => 'partner', 'id' => $req->id ?? ($match->id ?? 1)]) }}" class="px-3 py-1.5 rounded-xl bg-[#1677D2] text-white text-xs font-extrabold hover:bg-[#14213D]">Buka Chat</a>
<form method="POST" action="{{ route('student.partners.approve', $pm->id) }}">
                                @csrf
                                <button type="submit" class="btn-3d bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-xl text-xs font-extrabold cursor-pointer">&#10003; Setujui</button>
                            </form>
                            <form method="POST" action="{{ route('student.partners.reject', $pm->id) }}">
                                @csrf
                                <button type="submit" class="btn-3d bg-rose-600 hover:bg-rose-700 text-white px-3 py-1.5 rounded-xl text-xs font-extrabold cursor-pointer">&#10005; Tolak</button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('student.notifications.partner.dismiss', $pm->id) }}">
                            @csrf
                            <button type="submit" class="bg-slate-200 hover:bg-slate-300 text-slate-700 px-2.5 py-1.5 rounded-xl text-xs font-extrabold cursor-pointer">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-500">Belum ada notifikasi kerja sama partner.</p>
            @endforelse
        </div>
    </div>
    <!-- Bagian 2: Persetujuan Sesi dari Mentor Kampus -->
    <div class="card-3d p-6 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-extrabold text-[#14213D]">Notifikasi Persetujuan Sesi Mentor</h2>
                <p class="text-xs text-slate-500">Status pendaftaran sesi bimbingan yang telah disetujui atau ditolak Mentor</p>
            </div>
            <a href="{{ route('sessions.index') }}" class="text-xs font-extrabold text-[#1677D2] hover:underline">+ Cari Mentor &amp; Sesi &rarr;</a>
        </div>
        <div class="space-y-3">
            @forelse($mentorNotifs as $reg)
                @php
                    $st = $reg->status ?? 'pending';
                    $lbl = $st === 'approved' ? 'Disetujui Mentor (ACC)' : ($st === 'rejected' ? 'Ditolak Mentor' : 'Menunggu ACC Mentor');
                    $cls = $st === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($st === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800');
                @endphp
                <div class="p-4 rounded-xl bg-[#F4F7FC] border border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <p class="text-xs font-extrabold text-[#14213D]">{{ $reg->session->topic ?? ($reg->session->course->name ?? 'Sesi Mentoring') }}</p>
                            <span class="text-[10px] font-extrabold px-2.5 py-0.5 rounded-full {{ $cls }}">{{ $lbl }}</span>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1">
                            Mentor: <span class="font-bold text-slate-700">{{ $reg->session->mentor->name ?? 'Mentor' }}</span> &bull;
                            Jadwal: {{ $reg->session->session_date ?? '-' }} ({{ substr($reg->session->start_time ?? '00:00', 0, 5) }} - {{ substr($reg->session->end_time ?? '00:00', 0, 5) }})
                        </p>
                    </div>
                    <form method="POST" action="{{ route('student.notifications.mentor.dismiss', $reg->id) }}">
                        @csrf
                        <button type="submit" class="bg-slate-200 hover:bg-slate-300 text-slate-700 px-2.5 py-1.5 rounded-xl text-xs font-extrabold cursor-pointer">Hapus</button>
                    </form>
                </div>
            @empty
                <p class="text-xs text-slate-500">Belum ada notifikasi persetujuan sesi dari mentor.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection