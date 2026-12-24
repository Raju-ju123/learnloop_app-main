@extends('layouts.app')
@section('content')

@php
    $mentorSessionApprovals = \App\Models\MentorSession::with('course')
        ->where('mentor_id', auth()->id())->where(fn($q) => $q->where('mentor_notif_hidden', false)->orWhereNull('mentor_notif_hidden'))
        ->latest()
        ->get();
@endphp
@if($mentorSessionApprovals->isNotEmpty())
<div class="max-w-[1400px] mx-auto mb-6">
    <div class="card-3d p-6 space-y-3">
        <div>
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-base font-extrabold text-[#14213D]">Status Pengajuan Sesi Mentoring Anda</h2>
                <form method="POST" action="{{ route('mentor.notifications.clear') }}">
                    @csrf
                    <button type="submit" class="text-xs font-extrabold bg-slate-200 hover:bg-rose-100 text-slate-700 hover:text-rose-700 px-3 py-1 rounded-full transition cursor-pointer">Hapus Riwayat Selesai</button>
                </form>
            </div>
            <p class="text-xs text-slate-500">Persetujuan jadwal sesi mentoring oleh Admin Prodi</p>
        </div>
        <div class="space-y-2.5">
            @foreach($mentorSessionApprovals as $msa)
                @php
                    $st = $msa->status ?? 'pending';
                    $lbl = $st === 'approved' ? 'Disetujui Admin (Aktif)' : ($st === 'rejected' ? 'Ditolak Admin' : 'Menunggu ACC Admin');
                    $cls = $st === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($st === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800');
                @endphp
                <div class="p-3.5 rounded-xl bg-[#F4F7FC] border border-slate-200/80 flex items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-extrabold text-[#14213D]">{{ $msa->topic }} <span class="font-normal text-slate-500">({{ $msa->course->name ?? '-' }})</span></p>
                        <p class="text-[11px] text-slate-500">{{ $msa->session_date }} &bull; {{ substr($msa->start_time, 0, 5) }} - {{ substr($msa->end_time, 0, 5) }}</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="text-[10px] font-extrabold px-2.5 py-1 rounded-lg {{ $cls }}">{{ $lbl }}</span>
                        <form method="POST" action="{{ route('mentor.notifications.session.dismiss', $msa) }}">
                            @csrf
                            <button type="submit" class="bg-slate-200 hover:bg-slate-300 text-slate-700 px-2.5 py-1 rounded-lg text-[10px] font-extrabold cursor-pointer">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif@php
    $combinedNotifs = collect();
    foreach ($userRegistrations ?? [] as $reg) {
        $st = $reg->status ?? 'pending';
        $badgeText = $st === 'approved' ? 'Diterima' : ($st === 'rejected' ? 'Ditolak' : 'Menunggu');
        $badgeTone = $st === 'approved'
            ? 'bg-emerald-100 text-emerald-800'
            : ($st === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800');
        $combinedNotifs->push([
            'type' => 'user',
            'title' => 'Penerimaan User — ' . ($reg->student->name ?? 'Mahasiswa'),
            'subtitle' => 'NIM ' . ($reg->student->nim ?? '-') . ' • Sesi: ' . ($reg->session->topic ?? ($reg->session->course->name ?? 'Sesi Mentoring')) . ' • ' . (optional($reg->created_at)->diffForHumans() ?? 'Baru saja'),
            'badge' => $badgeText,
            'tone' => $badgeTone,
            'reg' => $reg,
            'status' => $st,
            'sort_ts' => optional($reg->created_at)->timestamp ?? 0,
        ]);
    }
    foreach ($verifiedSkills ?? [] as $vs) {
        $combinedNotifs->push([
            'type' => 'admin',
            'title' => 'Verifikasi Admin — MK ' . ($vs->course->name ?? 'Mata Kuliah'),
            'subtitle' => 'Pengajuan mata kuliah ajar diverifikasi Admin (Nilai/Bukti: ' . ($vs->grade ?? 'A') . ') • ' . (optional($vs->updated_at ?? $vs->created_at)->diffForHumans() ?? 'Terverifikasi'),
            'badge' => 'Terverifikasi',
            'tone' => 'bg-emerald-100 text-emerald-800',
            'reg' => null,
            'status' => 'verified',
            'sort_ts' => optional($vs->updated_at ?? $vs->created_at)->timestamp ?? 1,
        ]);
    }
    if ($combinedNotifs->where('type', 'admin')->isEmpty() && (auth()->user()->role === 'mentor' || (bool) auth()->user()->is_verified_mentor)) {
        $combinedNotifs->push([
            'type' => 'admin',
            'title' => 'Verifikasi Admin — Akun Mentor',
            'subtitle' => 'Pengajuan akun mentor telah diverifikasi oleh Admin Prodi',
            'badge' => 'Terverifikasi',
            'tone' => 'bg-emerald-100 text-emerald-800',
            'reg' => null,
            'status' => 'verified',
            'sort_ts' => 1,
        ]);
    }
    $combinedNotifs = $combinedNotifs->sortByDesc('sort_ts')->values();
@endphp
<div class="max-w-[1400px] mx-auto space-y-6">
    <!-- Header Halaman -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#14213D]">Notifikasi</h1>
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
            <p class="text-xs text-slate-500 mt-1">Gabungan notifikasi penerimaan user &amp; verifikasi oleh Admin</p>
        </div>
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
    <!-- Satu Kartu Notifikasi Gabungan -->
    <div class="card-3d p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div>
                <h2 class="text-base font-extrabold text-[#14213D]">Notifikasi</h2>
                <p class="text-xs text-slate-500">Penerimaan user &amp; verifikasi Admin</p>
            </div>
            <span class="text-[11px] font-extrabold bg-[#1677D2]/10 text-[#1677D2] px-3 py-1 rounded-full">
                {{ $combinedNotifs->count() }} Notifikasi
            </span>
        </div>
        <div class="space-y-3">
            @forelse($combinedNotifs as $item)
                <div class="p-4 rounded-xl bg-[#F4F7FC] border border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
                    <div class="min-w-0 space-y-1">
                        <p class="text-xs font-extrabold text-[#14213D]">{{ $item['title'] }}</p>
                        <p class="text-[11px] text-slate-500">{{ $item['subtitle'] }}</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="text-[10px] font-extrabold px-2.5 py-1 rounded-lg {{ $item['tone'] }}">{{ $item['badge'] }}</span>
                        @if($item['type'] === 'user' && $item['reg'])
                            @if($item['status'] !== 'approved' && \Illuminate\Support\Facades\Route::has('sessions.registrations.approve'))
                                <form method="POST" action="{{ route('sessions.registrations.approve', $item['reg']) }}">
                                    @csrf
                                    <button type="submit" class="btn-3d bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 text-[11px] font-extrabold cursor-pointer">Terima</button>
                                </form>
                            @endif
                            @if($item['status'] !== 'rejected' && \Illuminate\Support\Facades\Route::has('sessions.registrations.reject'))
                                <form method="POST" action="{{ route('sessions.registrations.reject', $item['reg']) }}">
                                    @csrf
                                    <button type="submit" class="btn-3d bg-rose-600 hover:bg-rose-700 text-white px-3 py-1.5 text-[11px] font-extrabold cursor-pointer">Tolak</button>
                                </form>
                            @endif
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-4 rounded-xl bg-[#F4F7FC] border border-slate-200/80 flex items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-extrabold text-[#14213D]">Notifikasi</p>
                        <p class="text-[11px] text-slate-500">Belum ada notifikasi penerimaan user atau verifikasi Admin</p>
                    </div>
                    <span class="text-[10px] font-extrabold bg-sky-100 text-[#1677D2] px-2.5 py-1 rounded-lg">Terbaru</span>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection