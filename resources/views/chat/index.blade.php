@extends('layouts.app')
@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#14213D]">Daftar Kontak Chat Aktif</h1>
            <p class="text-xs text-slate-500 mt-1">Kontak otomatis terbuka setelah Partner 1-on-1 atau Mentor menyetujui permintaan/pendaftaran Anda</p>
        </div>
        <a href="{{ route('student.notifications') }}" class="btn-3d bg-[#14213D] text-white px-4 py-2 text-xs font-extrabold">
            &larr; Cek Status di Notifikasi
        </a>
    </div>
    <div class="card-3d p-6 space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-extrabold text-[#14213D]">Partner Belajar &amp; Mentor yang Sudah Menyetujui</h2>
            <span class="text-[11px] font-extrabold bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">
                {{ $contacts->count() }} Kontak Tersedia
            </span>
        </div>
        <div class="space-y-3">
            @forelse($contacts as $ct)
                <div class="p-4 rounded-xl bg-[#F4F7FC] border border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] font-extrabold px-2.5 py-0.5 rounded-full {{ $ct['type'] === 'partner' ? 'bg-sky-100 text-[#1677D2]' : 'bg-indigo-100 text-indigo-700' }}">
                                {{ $ct['badge'] }}
                            </span>
                            <span class="text-[10px] font-extrabold bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-full">
                                DISETUJUI
                            </span>
                        </div>
                        <p class="text-sm font-extrabold text-[#14213D]">{{ $ct['name'] }}</p>
                        <p class="text-xs text-slate-500">{{ $ct['subtitle'] }}</p>
                    </div>
                    <a href="{{ route('chat.show', ['type' => $ct['type'], 'id' => $ct['room_id']]) }}"
                       class="btn-3d bg-[#1677D2] hover:bg-[#14213D] text-white px-4 py-2 text-xs font-extrabold">
                        Buka Chat &rarr;
                    </a>
                </div>
            @empty
                <div class="p-8 rounded-xl bg-[#F4F7FC] border border-slate-200/80 text-center space-y-2">
                    <p class="text-xs font-extrabold text-[#14213D]">Belum ada kontak di Chat</p>
                    <p class="text-xs text-slate-500">
                        Setelah Partner belajar atau Mentor menyetujui (ACC) pengajuan/pendaftaran sesi Anda, kontaknya otomatis muncul di sini.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection