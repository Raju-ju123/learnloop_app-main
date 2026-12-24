@extends('layouts.app')
@section('content')
<div class="max-w-2xl">
    <div class="flex items-center justify-between mb-5">
        <div>
            <h1 class="text-xl font-extrabold text-slate-800 mb-1">Edit Profil</h1>
            <p class="text-xs text-slate-500">Lengkapi biodata biar pencocokan partner lebih presisi.</p>
        </div>
        <a href="{{ route('student.profile.show') }}" class="btn-3d bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-xs font-bold px-4 py-2 rounded-xl">Lihat Profil</a>
    </div>
    <form method="POST" action="{{ route('student.profile.update') }}" class="bg-white rounded-2xl border border-slate-200 p-5 space-y-4 shadow-sm">
        @csrf
        @method('PUT')
        <div><label class="block text-xs font-bold text-slate-600 mb-1">Nama</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" required></div>
        <div><label class="block text-xs font-bold text-slate-600 mb-1">NIM</label>
            <input type="text" value="{{ $user->nim }}" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm" disabled></div>
        <div><label class="block text-xs font-bold text-slate-600 mb-1">Program Studi</label>
            <input type="text" name="prodi" value="{{ old('prodi', $user->prodi ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></div>
        <div><label class="block text-xs font-bold text-slate-600 mb-1">Semester</label>
            <input type="number" name="semester" min="1" max="14" value="{{ old('semester', $user->semester ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></div>
        <div><label class="block text-xs font-bold text-slate-600 mb-1">Keahlian <span class="font-normal text-slate-400">(pisahkan dengan koma)</span></label>
            <input type="text" name="keahlian" value="{{ old('keahlian', $user->keahlian ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></div>
        <button type="submit" class="btn-3d bg-[#1677D2] hover:bg-[#0F5FB0] border-b-4 border-[#0B4A8C] text-white text-sm font-bold px-5 py-2.5 rounded-xl cursor-pointer">Simpan Profil</button>
    </form>
</div>
@endsection