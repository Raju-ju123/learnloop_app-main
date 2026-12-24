@extends('layouts.app')
@section('content')
<div class="max-w-4xl mx-auto space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="text-[10px] font-extrabold bg-sky-100 text-[#1677D2] px-2.5 py-1 rounded-full uppercase">
                {{ $roomType === 'partner' ? 'RUANG CHAT PARTNER 1-ON-1' : 'RUANG CHAT SESI MENTOR' }}
            </span>
            <h1 class="text-xl font-extrabold text-[#14213D] mt-1.5">{{ $roomTitle }}</h1>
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
            <p class="text-xs text-slate-500">{{ $roomSubtitle }}</p>
        </div>
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('dashboard') }}"
           class="btn-3d bg-[#14213D] text-white px-4 py-2 text-xs font-extrabold">
            &larr; Kembali
        </a>
    </div>
    @if(session('success'))
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-extrabold">
            {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold">
            {{ $errors->first() }}
        </div>
    @endif
    <div class="card-3d p-5 space-y-4">
        <div id="chatBox" class="space-y-3 max-h-[420px] overflow-y-auto pr-1">
            @forelse($messages as $msg)
                @php
                    $isMine = (int)$msg->sender_id === (int)auth()->id();
                @endphp
                <div class="flex {{ $isMine ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-[75%] rounded-2xl px-4 py-2.5 text-xs {{ $isMine ? 'bg-[#1677D2] text-white' : 'bg-[#F4F7FC] text-slate-800 border border-slate-200/80' }}">
                        <div class="flex items-center justify-between gap-4 mb-1">
                            <span class="font-extrabold text-[11px] {{ $isMine ? 'text-sky-100' : 'text-[#14213D]' }}">
                                {{ $isMine ? 'Anda' : ($msg->sender->name ?? 'Pengguna') }}
                            </span>
                            <span class="text-[10px] {{ $isMine ? 'text-sky-200' : 'text-slate-400' }}">
                                {{ $msg->created_at ? $msg->created_at->format('H:i') : '' }}
                            </span>
                        </div>
                        <p class="leading-relaxed whitespace-pre-line">{{ $msg->message }}</p>
                    </div>
                </div>
            @empty
                <div class="py-10 text-center">
                    <p class="text-xs text-slate-400">Belum ada pesan di ruang diskusi ini. Mulai kirim pesan pertama di bawah.</p>
                </div>
            @endforelse
        </div>
        <form method="POST" action="{{ route('chat.send', ['type' => $roomType, 'id' => $roomId]) }}" class="pt-3 border-t border-slate-100 flex items-center gap-2.5">
            @csrf
            <input type="text" name="message" required autocomplete="off"
                placeholder="Ketik pesan diskusi belajar atau jadwal pertemuan..."
                class="flex-1 rounded-xl border border-slate-200 bg-[#F4F7FC] px-4 py-2.5 text-xs font-semibold text-slate-900 focus:border-[#1677D2] focus:bg-white focus:outline-none">
            <button type="submit" class="btn-3d bg-[#1677D2] hover:bg-[#14213D] text-white px-5 py-2.5 text-xs font-extrabold cursor-pointer">
                Kirim
            </button>
        </form>
    </div>
</div>
<script>
    const chatBox = document.getElementById('chatBox');
    if (chatBox) {
        chatBox.scrollTop = chatBox.scrollHeight;
    }
</script>
@endsection