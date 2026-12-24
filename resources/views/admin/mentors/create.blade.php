@extends('layouts.app')
@section('content')
<div class="max-w-[900px] mx-auto space-y-6">
    <!-- Header Halaman -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#14213D]">Tambah Akun Mentor</h1>
            <p class="text-xs text-slate-500 mt-1">Pembuatan akun mentor terverifikasi hanya dapat dilakukan oleh Admin Prodi</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn-3d bg-white hover:bg-slate-50 text-[#14213D] border border-slate-200 px-4 py-2 text-xs font-extrabold">
            &larr; Kembali ke Dashboard
        </a>
    </div>
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-extrabold">
            {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
            <p class="font-extrabold">Periksa kembali data yang dimasukkan:</p>
            <ul class="list-disc pl-4">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <!-- Form Tambah Akun Mentor -->
    <div class="card-3d p-6">
        <form method="POST" action="{{ route('admin.mentors.store') }}" class="space-y-5">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-[#14213D] mb-1.5">Nama Lengkap Mentor</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Ahmad Fauzan"
                        class="w-full rounded-xl border border-slate-200 bg-[#F4F7FC] px-3.5 py-2.5 text-xs font-semibold text-slate-900 focus:border-[#1677D2] focus:bg-white focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-extrabold text-[#14213D] mb-1.5">NIM Mentor</label>
                    <input type="text" name="nim" value="{{ old('nim') }}" required placeholder="Contoh: 2101015"
                        class="w-full rounded-xl border border-slate-200 bg-[#F4F7FC] px-3.5 py-2.5 text-xs font-semibold text-slate-900 focus:border-[#1677D2] focus:bg-white focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-extrabold text-[#14213D] mb-1.5">Email Akademik</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="mentor@learnloop.ac.id"
                        class="w-full rounded-xl border border-slate-200 bg-[#F4F7FC] px-3.5 py-2.5 text-xs font-semibold text-slate-900 focus:border-[#1677D2] focus:bg-white focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-extrabold text-[#14213D] mb-1.5">Password Login</label>
                    <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter"
                        class="w-full rounded-xl border border-slate-200 bg-[#F4F7FC] px-3.5 py-2.5 text-xs font-semibold text-slate-900 focus:border-[#1677D2] focus:bg-white focus:outline-none">
                </div>
            </div>
            <div>
                <label class="block text-xs font-extrabold text-[#14213D] mb-1.5">Mata Kuliah Ajar Terverifikasi (Opsional)</label>
                <input type="text" name="course_name" list="courseSuggestions" value="{{ old('course_name') }}"
                    placeholder="Ketik nama mata kuliah, contoh: Basis Data atau Pemrograman Web"
                    class="w-full rounded-xl border border-slate-200 bg-[#F4F7FC] px-3.5 py-2.5 text-xs font-semibold text-slate-900 focus:border-[#1677D2] focus:bg-white focus:outline-none">
                <datalist id="courseSuggestions">
                    @foreach($courses ?? [] as $course)
                        <option value="{{ $course->name }}"></option>
                    @endforeach
                </datalist>
                <p class="text-[11px] text-slate-500 mt-1">Ketik nama mata kuliah yang dikuasai mentor (otomatis diverifikasi Nilai A).</p>
            </div>
            <div class="pt-2 flex items-center justify-end gap-3 border-t border-slate-100">
                <a href="{{ route('dashboard') }}" class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100">Batal</a>
                <button type="submit" class="btn-3d bg-[#1677D2] hover:bg-[#14213D] text-white px-5 py-2.5 text-xs font-extrabold cursor-pointer">
                    + Simpan &amp; Aktifkan Akun Mentor
                </button>
            </div>
        </form>
    </div>
</div>
@endsection