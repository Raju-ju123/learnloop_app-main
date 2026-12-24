@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Akses Cepat Belajar -->
    <div class="card-3d p-5 flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="inline-block text-[10px] font-extrabold uppercase tracking-wider bg-[#1677D2]/10 text-[#1677D2] px-2.5 py-1 rounded-lg">
                Akses Cepat Belajar
            </span>
            <p class="text-xs text-slate-500 mt-1.5">
                Temukan partner study match 1-on-1, daftar sesi mentor, atau atur jadwal luang.
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('matching.index') }}" class="btn-3d bg-[#1677D2] hover:bg-blue-700 text-white px-4 py-2 text-xs font-extrabold">
                Cari Partner Belajar
            </a>
            <a href="{{ route('sessions.index') }}" class="btn-3d bg-[#14213D] hover:bg-slate-800 text-white px-4 py-2 text-xs font-extrabold">
                Cari Mentor Kampus
            </a>
        </div>
    </div>

    <!-- 3 Kartu Ringkasan -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="card-3d p-5 space-y-1.5">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">MK Dipelajari / Dibutuhkan</p>
            <p class="text-3xl font-extrabold text-[#1677D2]">{{ $user->neededSkills()->count() }}</p>
            <p class="text-xs text-slate-500">Mata kuliah target belajar</p>
        </div>
        <div class="card-3d p-5 space-y-1.5">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Partner Study Match</p>
            <p class="text-3xl font-extrabold text-emerald-600">{{ $matches->count() }}</p>
            <p class="text-xs text-slate-500">Koneksi belajar 1-on-1</p>
        </div>
        <div class="card-3d p-5 space-y-1.5">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Rating Reputasi Belajar</p>
            <p class="text-3xl font-extrabold text-amber-500">
                ★ {{ $averageRating ? number_format((float) $averageRating, 1) : '5.0' }}
            </p>
            <p class="text-xs text-slate-500">Evaluasi rekan &amp; mentor</p>
        </div>
    </div>

    <!-- Mata Kuliah & Jadwal Luang + Sesi Mentor Terdekat -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div class="card-3d p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-extrabold text-[#14213D]">Mata Kuliah &amp; Jadwal Luang Anda</h2>
                <a href="{{ route('profile.skills.edit') }}" class="text-xs font-extrabold text-[#1677D2] hover:underline">
                    Ubah &rarr;
                </a>
            </div>
            <div class="space-y-3 text-xs">
                <div>
                    <p class="font-bold text-slate-700 mb-1.5">Mata Kuliah yang Dipelajari:</p>
                    @php $neededList = $user->skills->where('type', 'needed'); @endphp
                    @if($neededList->isNotEmpty())
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($neededList as $sk)
                                <span class="bg-sky-50 text-[#1677D2] border border-sky-200 px-2.5 py-1 rounded-lg font-bold">
                                    {{ $sk->course->name ?? 'MK' }}
                                </span>
                            @endforeach
                        </div>
                    @else
                        <p class="text-slate-400">Belum memilih mata kuliah. Klik "Ubah" untuk mengatur MK &amp; Jadwal Luang.</p>
                    @endif
                </div>
                <div>
                    <p class="font-bold text-slate-700 mb-1.5">Jadwal Luang Aktif:</p>
                    @if($user->availabilities->isNotEmpty())
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($user->availabilities as $slot)
                                <span class="bg-slate-100 text-slate-700 border border-slate-200 px-2.5 py-1 rounded-lg font-semibold">
                                    {{ $slot->day_of_week }}, {{ substr($slot->start_time, 0, 5) }} - {{ substr($slot->end_time, 0, 5) }}
                                </span>
                            @endforeach
                        </div>
                    @else
                        <p class="text-slate-400">Belum ada jadwal luang ditambahkan.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="card-3d p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-extrabold text-[#14213D]">Sesi Mentor Kampus Terdekat</h2>
                <a href="{{ route('sessions.index') }}" class="text-xs font-extrabold text-[#1677D2] hover:underline">
                    Lihat Semua &rarr;
                </a>
            </div>
            <div class="space-y-3">
                @forelse($upcomingSessions as $session)
                    <div class="p-4 rounded-xl bg-[#F4F7FC] border border-slate-200/80 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <span class="inline-block text-[10px] font-extrabold uppercase bg-sky-100 text-[#1677D2] px-2 py-0.5 rounded-md mb-1">
                                {{ $session->course->name ?? 'Mata Kuliah' }}
                            </span>
                            <p class="text-sm font-extrabold text-[#14213D] truncate">{{ $session->topic }}</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">
                                Mentor: {{ $session->mentor->name ?? 'Mentor' }} &bull; {{ $session->session_date }}
                            </p>
                        </div>
                        <a href="{{ route('sessions.index') }}" class="btn-3d bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 text-xs font-extrabold shrink-0">
                            Detail
                        </a>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 py-4 text-center">Belum ada sesi mentor terdekat.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Riwayat & Status Study Match -->
    <div class="card-3d p-6 space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-base font-extrabold text-[#14213D]">Riwayat &amp; Status Study Match</h2>
                <p class="text-xs text-slate-500">Konfirmasi jadwal temu, koordinasi via chat, selesaikan sesi, dan kirim evaluasi anonim.</p>
            </div>
            <span class="text-xs font-bold text-slate-500 bg-slate-100 border border-slate-200 px-3 py-1 rounded-full">
                Total: {{ $matches->count() }} Sesi
            </span>
        </div>

        @forelse($matches as $match)
            @php
                $isStudentA = (int) $match->student_a_id === (int) $user->id;
                $partner = $isStudentA ? $match->studentB : $match->studentA;
                $myTeaches = $isStudentA ? $match->courseATeaches : $match->courseBTeaches;
                $partnerTeaches = $isStudentA ? $match->courseBTeaches : $match->courseATeaches;
            @endphp
            <div class="rounded-xl border border-slate-200 p-4 bg-[#F4F7FC] space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-extrabold text-sm text-[#14213D]">{{ $partner->name }}</span>
                            <span class="text-[10px] font-bold bg-white border border-slate-200 px-2 py-0.5 rounded">NIM {{ $partner->nim }}</span>
                            <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-full bg-indigo-100 text-indigo-700">{{ $match->status }}</span>
                        </div>
                        <p class="text-xs text-slate-600 mt-1">
                            Anda mengajar: <strong>{{ $myTeaches->name ?? '-' }}</strong> &harr; Partner mengajar: <strong>{{ $partnerTeaches->name ?? '-' }}</strong>
                            ({{ $match->matched_day }}, {{ substr($match->matched_time_slot, 0, 13) }})
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        @if($match->status === 'pending')
                            <form method="POST" action="{{ route('matching.accept', $match) }}">
                                @csrf
                                <button class="btn-3d bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 text-xs font-extrabold">Terima Match</button>
                            </form>
                        @elseif($match->status === 'accepted')
                            <a href="{{ route('chat.show', ['type' => 'partner', 'id' => $match->id]) }}" class="btn-3d bg-[#1677D2] hover:bg-[#14213D] text-white px-4 py-2 text-xs font-extrabold">
                                Buka Chat
                            </a>
                            <form method="POST" action="{{ route('matching.complete', $match) }}">
                                @csrf
                                <button class="btn-3d bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 text-xs font-extrabold">Tandai Selesai</button>
                            </form>
                        @elseif($match->status === 'completed')
                            @if(in_array((int) $match->id, $sentMatchFeedbackIds ?? [], true))
                                <span class="text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 px-3 py-1.5 rounded-xl">
                                    ✓ Feedback Anonim Terkirim
                                </span>
                            @else
                                <form method="POST" action="{{ route('feedback.store') }}" class="flex flex-wrap items-center gap-2">
                                    @csrf
                                    <input type="hidden" name="target_type" value="match">
                                    <input type="hidden" name="target_id" value="{{ $match->id }}">
                                    <input type="hidden" name="recipient_user_id" value="{{ $partner->id }}">
                                    <select name="rating" class="border border-slate-300 bg-white rounded-xl px-2.5 py-1.5 text-xs font-semibold">
                                        <option value="5">5 / 5</option>
                                        <option value="4">4 / 5</option>
                                        <option value="3">3 / 5</option>
                                        <option value="2">2 / 5</option>
                                        <option value="1">1 / 5</option>
                                    </select>
                                    <input type="text" name="comment" placeholder="Komentar anonim untuk Kaprodi..." class="border border-slate-300 bg-white rounded-xl px-3 py-1.5 text-xs">
                                    <button class="btn-3d bg-amber-500 hover:bg-amber-600 text-white px-3.5 py-1.5 text-xs font-extrabold">Kirim Feedback</button>
                                </form>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="text-xs text-slate-400 text-center py-6">Belum ada riwayat Study Match.</p>
        @endforelse
    </div>
</div>
@endsection
