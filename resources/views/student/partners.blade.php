@extends('layouts.app')
@section('content')
<div class="max-w-[1400px] mx-auto space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#14213D]">Cari &amp; Cocokkan Partner Belajar (1-on-1)</h1>
            <p class="text-xs text-slate-500 mt-1">Sistem mencocokkan otomatis rekan dengan mata kuliah target belajar dan jadwal luang yang searah</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('student.notifications') }}" class="btn-3d bg-white hover:bg-slate-50 text-[#14213D] border border-slate-200 px-4 py-2 text-xs font-extrabold">
                Notifikasi Partner
            </a>
<a href="{{ route('student.profile.edit') }}" class="flex items-center justify-between gap-3 px-4 py-2.5 rounded-xl text-xs font-extrabold transition {{ request()->routeIs('student.profile.*') ? 'bg-[#1677D2] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
    <span class="flex items-center gap-3">
        <span>✏️</span>
        <span>Edit Profil</span>
    </span>
</a>
            <a href="{{ route('dashboard') }}" class="btn-3d bg-[#14213D] text-white px-4 py-2 text-xs font-extrabold">
                &larr; Dashboard Belajar
            </a>
        </div>
    </div>
    <!-- Bar Pencarian & Pencocokan Otomatis -->
    <div class="card-3d p-5">
        <form method="GET" action="{{ route('student.partners') }}" class="flex flex-wrap items-center gap-3">
            <div class="flex-1 min-w-[240px]">
                <input type="text" name="q" value="{{ $q ?? '' }}"
                    placeholder="Cari nama mahasiswa, NIM, atau mata kuliah (misal: Basis Data)..."
                    class="w-full rounded-xl border border-slate-200 bg-[#F4F7FC] px-4 py-2.5 text-xs font-semibold text-slate-900 focus:border-[#1677D2] focus:bg-white focus:outline-none">
            </div>
            <label class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl bg-[#F4F7FC] border border-slate-200 text-xs font-extrabold text-[#14213D] cursor-pointer">
                <input type="checkbox" name="only_match" value="1" {{ !empty($onlyMatch) ? 'checked' : '' }} class="rounded text-[#1677D2]">
                <span>Hanya Rekomendasi Cocok</span>
            </label>
            <button type="submit" class="btn-3d bg-[#1677D2] hover:bg-[#14213D] text-white px-5 py-2.5 text-xs font-extrabold cursor-pointer">
                Cari &amp; Cocokkan
            </button>
            @if(!empty($q) || !empty($onlyMatch))
                <a href="{{ route('student.partners') }}" class="px-3.5 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100">Reset</a>
            @endif
        </form>
    </div>
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-extrabold">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-extrabold">
            {{ session('error') }}
        </div>
    @endif
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($students as $st)
            @php
                $existing = $myMatches->first(fn($m) =>
                    ((int)($m->requester_id ?? $m->student_a_id) === (int)auth()->id() && (int)($m->partner_id ?? $m->student_b_id) === (int)$st->id) ||
                    ((int)($m->partner_id ?? $m->student_b_id) === (int)auth()->id() && (int)($m->requester_id ?? $m->student_a_id) === (int)$st->id)
                );
            @endphp
            <div class="card-3d p-5 flex flex-col justify-between space-y-4 {{ $st->is_recommended ? 'ring-2 ring-[#1677D2]/30' : '' }}">
                <div class="space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        @if($st->is_recommended)
                            <span class="text-[10px] font-extrabold bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-full">
                                COCOK {{ $st->match_score }}%
                            </span>
                        @else
                            <span class="text-[10px] font-extrabold bg-sky-100 text-[#1677D2] px-2.5 py-1 rounded-full">
                                SKOR {{ $st->match_score }}%
                            </span>
                        @endif
                        <span class="text-[11px] font-bold text-slate-400">NIM {{ $st->nim ?? '-' }}</span>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-[#14213D]">{{ $st->name }}</h3>
                        <p class="text-[11px] text-slate-500">{{ $st->email }}</p>
                    </div>
                    @if($st->shared_courses->isNotEmpty())
                        <div class="p-2.5 rounded-xl bg-emerald-50/80 border border-emerald-200/70">
                            <p class="text-[10px] font-extrabold text-emerald-800 uppercase">Mata Kuliah Cocok:</p>
                            <p class="text-xs font-bold text-emerald-900 mt-0.5">{{ $st->shared_courses->implode(', ') }}</p>
                        </div>
                    @elseif($st->all_courses->isNotEmpty())
                        <div class="p-2.5 rounded-xl bg-[#F4F7FC] border border-slate-200/70">
                            <p class="text-[10px] font-extrabold text-slate-500 uppercase">Target Belajar:</p>
                            <p class="text-xs font-semibold text-slate-700 mt-0.5">{{ $st->all_courses->implode(', ') }}</p>
                        </div>
                    @endif
                </div>
                @if($existing)
                    @php
                        $stStatus = $existing->status ?? 'pending';
                        $isAccepted = in_array($stStatus, ['accepted', 'approved']);
                        $isRejected = $stStatus === 'rejected';
                    @endphp
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-xs font-extrabold px-3 py-1.5 rounded-xl {{ $isAccepted ? 'bg-emerald-100 text-emerald-800' : ($isRejected ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                            {{ $isAccepted ? 'Partner Terhubung (ACC)' : ($isRejected ? 'Permintaan Ditolak' : 'Menunggu Persetujuan') }}
                        </span>
                    </div>
                @else
                    <form method="POST" action="{{ route('student.partners.request') }}" class="pt-3 border-t border-slate-100 space-y-2.5">
                        @csrf
                        <input type="hidden" name="partner_id" value="{{ $st->id }}">
                        <input type="text" name="topic" required
                            value="{{ $st->shared_courses->first() ?? $st->all_courses->first() ?? '' }}"
                            placeholder="Topik / MK belajar bersama..."
                            class="w-full rounded-xl border border-slate-200 bg-[#F4F7FC] px-3 py-2 text-xs font-semibold text-slate-900 focus:border-[#1677D2] focus:bg-white focus:outline-none">
                        <button type="submit" class="w-full btn-3d bg-[#1677D2] hover:bg-[#14213D] text-white py-2 text-xs font-extrabold cursor-pointer">
                            + Ajukan Kerja Sama Belajar
                        </button>
                    </form>
                @endif
            </div>
        @empty
            <div class="col-span-full card-3d p-8 text-center">
                <p class="text-xs text-slate-500">Tidak ada partner belajar yang sesuai dengan kriteria pencarian/pencocokan saat ini.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection