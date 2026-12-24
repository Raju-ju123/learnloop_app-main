@extends('layouts.app')
@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="text-[10px] font-extrabold bg-indigo-100 text-indigo-700 px-2.5 py-1 rounded-full uppercase">
                PENGATURAN AKUN MENTOR
            </span>
            <h1 class="text-2xl font-extrabold text-[#14213D] mt-1.5">Edit Profil Mentor</h1>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui identitas, NIM, email, dan bio singkat yang tampil pada profil mentor Anda.</p>
        </div>
<div class="flex flex-wrap items-center gap-2">
<a href="{{ route('mentor.profile.view') }}" class="btn-3d bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-xs font-bold px-4 py-2 rounded-xl">Lihat Profil</a>
        <a href="{{ route('mentor.dashboard') }}" class="btn-3d bg-[#14213D] text-white px-4 py-2 text-xs font-extrabold">
            &larr; Kembali ke Dashboard Mentor
        </a>
</div>
    </div>
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-extrabold">
            {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold space-y-1">
            @foreach($errors->all() as $err)
                <p>&bull; {{ $err }}</p>
            @endforeach
        </div>
    @endif
    <div class="card-3d p-6">
        <form method="POST" action="{{ route('mentor.profile.update') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-[#14213D] mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $mentor->name) }}" required
                        class="w-full rounded-xl border border-slate-200 bg-[#F4F7FC] px-3.5 py-2.5 text-xs font-semibold text-slate-900 focus:border-[#1677D2] focus:bg-white focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-extrabold text-[#14213D] mb-1.5">NIM / ID Mentor</label>
                    <input type="text" name="nim" value="{{ old('nim', $mentor->nim) }}"
                        class="w-full rounded-xl border border-slate-200 bg-[#F4F7FC] px-3.5 py-2.5 text-xs font-semibold text-slate-900 focus:border-[#1677D2] focus:bg-white focus:outline-none">
                </div>
            </div>
            <div>
                <label class="block text-xs font-extrabold text-[#14213D] mb-1.5">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email', $mentor->email) }}" required
                    class="w-full rounded-xl border border-slate-200 bg-[#F4F7FC] px-3.5 py-2.5 text-xs font-semibold text-slate-900 focus:border-[#1677D2] focus:bg-white focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-extrabold text-[#14213D] mb-1.5">Bio / Fokus Bimbingan</label>
                <textarea name="bio" rows="3" placeholder="Contoh: Fokus bimbingan praktik Basis Data, SQL, dan perancangan skema relasional..."
                    class="w-full rounded-xl border border-slate-200 bg-[#F4F7FC] px-3.5 py-2.5 text-xs font-semibold text-slate-900 focus:border-[#1677D2] focus:bg-white focus:outline-none">{{ old('bio', $mentor->bio ?? '') }}</textarea>
            </div>
            <div class="pt-3 border-t border-slate-100 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-[#14213D] mb-1.5">Password Baru (Opsional)</label>
                    <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah password"
                        class="w-full rounded-xl border border-slate-200 bg-[#F4F7FC] px-3.5 py-2.5 text-xs font-semibold text-slate-900 focus:border-[#1677D2] focus:bg-white focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-extrabold text-[#14213D] mb-1.5">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" placeholder="Ulangi password baru"
                        class="w-full rounded-xl border border-slate-200 bg-[#F4F7FC] px-3.5 py-2.5 text-xs font-semibold text-slate-900 focus:border-[#1677D2] focus:bg-white focus:outline-none">
                </div>
            </div>
            <div class="pt-2 flex justify-end">
                <button type="submit" class="btn-3d bg-[#1677D2] hover:bg-[#14213D] text-white px-6 py-2.5 text-xs font-extrabold cursor-pointer">
                    Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </div>
</div>
@endsection