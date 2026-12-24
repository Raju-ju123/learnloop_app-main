@extends('layouts.app')
@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="text-[10px] font-extrabold bg-sky-100 text-[#1677D2] px-2.5 py-1 rounded-full uppercase">
                PROFIL MAHASISWA
            </span>
            <h1 class="text-2xl font-extrabold text-[#14213D] mt-1.5">{{ $student->name }}</h1>
            <p class="text-xs text-slate-500">NIM: {{ $student->nim ?? '-' }} &bull; {{ $student->email }}</p>
        </div>
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('admin.students.index') }}"
           class="btn-3d bg-[#14213D] text-white px-4 py-2 text-xs font-extrabold">
            &larr; Kembali ke Data Mahasiswa
        </a>
    </div>
    <div class="card-3d p-6 space-y-5">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
            <div class="p-4 rounded-xl bg-[#F4F7FC] border border-slate-200/80">
                <p class="text-slate-400 font-bold uppercase text-[10px]">Nama Lengkap</p>
                <p class="font-extrabold text-[#14213D] text-sm mt-1">{{ $student->name }}</p>
            </div>
            <div class="p-4 rounded-xl bg-[#F4F7FC] border border-slate-200/80">
                <p class="text-slate-400 font-bold uppercase text-[10px]">NIM</p>
                <p class="font-extrabold text-[#14213D] text-sm mt-1">{{ $student->nim ?? '-' }}</p>
            </div>
            <div class="p-4 rounded-xl bg-[#F4F7FC] border border-slate-200/80">
                <p class="text-slate-400 font-bold uppercase text-[10px]">Email &amp; Peran</p>
                <p class="font-extrabold text-[#14213D] text-sm mt-1">{{ $student->email }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5 uppercase">{{ $student->role ?? 'student' }}</p>
            </div>
        </div>
        <div class="space-y-2">
            <h2 class="text-sm font-extrabold text-[#14213D]">Mata Kuliah / Target Belajar</h2>
            @if(!empty($skills) && count($skills) > 0)
                <div class="flex flex-wrap gap-2">
                    @foreach($skills as $sk)
                        <span class="px-3 py-1.5 rounded-xl bg-sky-50 border border-sky-200 text-xs font-extrabold text-[#1677D2]">
                            {{ $sk }}
                        </span>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-slate-500">Belum ada data mata kuliah target belajar yang tercatat.</p>
            @endif
        </div>
    </div>
</div>
@endsection