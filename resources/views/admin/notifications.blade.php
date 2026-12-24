@extends('layouts.app')
@section('content')

@php
    $pendingMentorSessions = \App\Models\MentorSession::with(['mentor', 'course'])
        ->whereIn('status', ['pending', 'approved', 'rejected'])->where(fn($q) => $q->where('admin_notif_hidden', false)->orWhereNull('admin_notif_hidden'))
        ->latest()
        ->get();
@endphp
<div class="max-w-[1400px] mx-auto mb-6">
    <div class="card-3d p-6 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-extrabold text-[#14213D]">Pengajuan Sesi Mentoring dari Mentor</h2>
                <p class="text-xs text-slate-500">Setujui (ACC) atau tolak jadwal sesi bimbingan yang diajukan oleh Mentor</p>
            </div>
            <div class="flex items-center gap-2">
                <form method="POST" action="{{ route('admin.notifications.clear') }}">
                    @csrf
                    <button type="submit" class="text-xs font-extrabold bg-slate-200 hover:bg-rose-100 text-slate-700 hover:text-rose-700 px-3 py-1 rounded-full transition cursor-pointer">Hapus Riwayat Selesai</button>
                </form>
                <span class="text-xs font-extrabold bg-amber-100 text-amber-800 px-3 py-1 rounded-full">
                {{ $pendingMentorSessions->where('status', 'pending')->count() }} Menunggu ACC
                </span>
            </div>
        </div>
        <div class="space-y-3">
            @forelse($pendingMentorSessions as $pSes)
                @php
                    $st = $pSes->status ?? 'pending';
                    $badgeLabel = $st === 'approved' ? 'Disetujui (ACC)' : ($st === 'rejected' ? 'Ditolak' : 'Menunggu ACC');
                    $badgeClass = $st === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($st === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800');
                @endphp
                <div class="p-4 rounded-xl bg-[#F4F7FC] border border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <p class="text-xs font-extrabold text-[#14213D]">{{ $pSes->topic }}</p>
                            <span class="text-[10px] font-extrabold px-2 py-0.5 rounded {{ $badgeClass }}">{{ $badgeLabel }}</span>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-0.5">
                            Mentor: <span class="font-bold text-slate-700">{{ $pSes->mentor->name ?? '-' }}</span> &bull;
                            MK: <span class="font-bold text-slate-700">{{ $pSes->course->name ?? '-' }}</span> &bull;
                            {{ $pSes->session_date }} ({{ substr($pSes->start_time, 0, 5) }} - {{ substr($pSes->end_time, 0, 5) }}) &bull;
                            Kuota: {{ $pSes->max_quota }}
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        @if($st !== 'approved')
                            <form method="POST" action="{{ route('admin.sessions.approve', $pSes) }}">
                                @csrf
                                <button type="submit" class="btn-3d bg-emerald-600 hover:bg-emerald-700 text-white px-3.5 py-1.5 rounded-xl text-xs font-extrabold cursor-pointer">&#10003; Setujui Sesi</button>
                            </form>
                        @endif
                        @if($st !== 'rejected')
                            <form method="POST" action="{{ route('admin.sessions.reject', $pSes) }}">
                                @csrf
                                <button type="submit" class="btn-3d bg-rose-600 hover:bg-rose-700 text-white px-3.5 py-1.5 rounded-xl text-xs font-extrabold cursor-pointer">&#10005; Tolak</button>
                            </form>
                        @endif
                                            <form method="POST" action="{{ route('admin.notifications.session.dismiss', $pSes) }}">
                            @csrf
                            <button type="submit" title="Hapus Notifikasi" class="bg-slate-200 hover:bg-slate-300 text-slate-700 px-2.5 py-1.5 rounded-xl text-xs font-extrabold cursor-pointer">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-500">Belum ada pengajuan sesi mentoring dari mentor.</p>
            @endforelse
        </div>
    </div>
</div><div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Notifikasi &amp; Verifikasi Mentor</h1>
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
            <p class="text-xs text-slate-500 mt-0.5">Verifikasi khusus untuk mentor &amp; mata kuliah ajar. Mahasiswa belajar tampil sebagai log aktivitas.</p>
        </div>
        <a href="{{ route('admin.index') }}" class="btn-3d bg-slate-800 text-white px-4 py-2 rounded-xl text-xs font-extrabold">&larr; Kembali ke Dashboard Admin</a>
    </div>
    <!-- Antrean yang Belum Diverifikasi -->
    <div class="card-3d p-6 space-y-3">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-base font-extrabold text-slate-900">Antrean Verifikasi Mentor &amp; MK Ajar</h2>
                <p class="text-xs text-slate-500">Daftar pengajuan mentor/MK ajar yang masih menunggu persetujuan.</p>
            </div>
            <span class="text-[10px] font-extrabold uppercase bg-amber-100 text-amber-800 px-3 py-1 rounded-full">
                {{ ($pendingMentorItems ?? collect())->count() }} Menunggu
            </span>
        </div>
        @forelse($pendingMentorItems ?? [] as $item)
            <div class="p-4 rounded-2xl bg-amber-50/50 border border-amber-200 flex flex-wrap items-center justify-between gap-3">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-extrabold uppercase px-2.5 py-0.5 rounded bg-amber-100 text-amber-800">{{ $item['badge'] }}</span>
                        <span class="text-[11px] text-slate-400">{{ $item['time'] }}</span>
                    </div>
                    <p class="text-sm font-extrabold text-slate-900">{{ $item['title'] }}</p>
                    <p class="text-xs text-slate-500">{{ $item['subtitle'] }}</p>
                </div>
                @if($item['user'] && $item['course_id'])
                    <form method="POST" action="{{ route('admin.mentor.course') }}" class="inline">
                        @csrf
                        <input type="hidden" name="mentor_id" value="{{ $item['user']->id }}">
                        <input type="hidden" name="course_id" value="{{ $item['course_id'] }}">
                        <input type="hidden" name="grade" value="A">
                        <button type="submit" class="btn-3d bg-emerald-600 hover:bg-emerald-700 border-emerald-900 text-white px-3.5 py-2 rounded-xl text-xs font-extrabold cursor-pointer">
                            &#10003; Verifikasi Mentor &amp; MK
                        </button>
                    </form>
                @endif
            </div>
        @empty
            <p class="text-xs text-slate-400 text-center py-5">Tidak ada antrean verifikasi mentor yang tertunda.</p>
        @endforelse
    </div>
    <!-- Riwayat Mentor & MK Ajar yang Sudah Terverifikasi -->
    <div class="card-3d p-6 space-y-3">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-base font-extrabold text-slate-900">Riwayat Verifikasi Mentor &amp; MK Ajar</h2>
                <p class="text-xs text-slate-500">Data yang sudah berhasil diverifikasi dan aktif.</p>
            </div>
            <span class="text-[10px] font-extrabold uppercase bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">
                {{ ($verifiedMentorItems ?? collect())->count() }} Terverifikasi
            </span>
        </div>
        @forelse($verifiedMentorItems ?? [] as $item)
            <div class="p-3.5 rounded-2xl bg-emerald-50/50 border border-emerald-200/80 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">{{ $item['badge'] }}</span>
                    <p class="text-xs font-extrabold text-slate-900 mt-1">{{ $item['title'] }}</p>
                    <p class="text-[11px] text-slate-500">{{ $item['subtitle'] }}</p>
                </div>
                <span class="text-[11px] text-slate-400">{{ $item['time'] }}</span>
            </div>
        @empty
            <p class="text-xs text-slate-400 text-center py-5">Belum ada riwayat verifikasi mentor.</p>
        @endforelse
    </div>
    <!-- Log Aktivitas Umum -->
    <div class="card-3d p-6 space-y-3">
        <div>
            <h2 class="text-base font-extrabold text-slate-900">Log Aktivitas Sesi, Match &amp; Mahasiswa</h2>
            <p class="text-xs text-slate-500">Informasi aktivitas sistem (mahasiswa belajar tidak memerlukan verifikasi).</p>
        </div>
        @forelse($activityItems ?? [] as $act)
            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded {{ $act['tone'] }}">{{ $act['badge'] }}</span>
                    <p class="text-xs font-extrabold text-slate-900 mt-1">{{ $act['title'] }}</p>
                    <p class="text-[11px] text-slate-500">{{ $act['subtitle'] }}</p>
                </div>
                <span class="text-[11px] text-slate-400">{{ $act['time'] }}</span>
            </div>
        @empty
            <p class="text-xs text-slate-400 text-center py-6">Belum ada aktivitas lain.</p>
        @endforelse
    </div>
</div>
@endsection