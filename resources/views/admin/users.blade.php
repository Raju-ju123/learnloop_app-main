@extends('layouts.app')
@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Data User (Mahasiswa Belajar)</h1>
            <p class="text-xs text-slate-500 mt-0.5">Daftar akun mahasiswa peserta belajar beserta mata kuliah yang dipelajari.</p>
        </div>
        <a href="{{ route('admin.index') }}" class="btn-3d bg-slate-800 text-white px-4 py-2 rounded-xl text-xs font-extrabold">&larr; Kembali ke Dashboard Admin</a>
    </div>
    <div class="card-3d p-6 space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-extrabold text-slate-900">Daftar Mahasiswa Belajar</h2>
            <span class="text-[10px] font-extrabold uppercase bg-sky-100 text-[#1976D2] px-3 py-1 rounded-full">
                {{ ($studentList ?? collect())->count() }} User
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-200 text-[10px] font-extrabold uppercase text-slate-500 bg-slate-50">
                        <th class="py-2.5 px-3">Nama &amp; NIM</th>
                        <th class="py-2.5 px-3">Sem / Umur</th>
                        <th class="py-2.5 px-3">MK Dipelajari</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($studentList ?? [] as $s)
                        @php $mkBelajar = $s->neededSkills ?? collect(); @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3 px-3">
                                <p class="font-extrabold text-slate-900">{{ $s->name }}</p>
                                <p class="text-[11px] text-slate-500">NIM {{ $s->nim ?? '-' }} &bull; {{ $s->email }}</p>
                            </td>
                            <td class="py-3 px-3 text-slate-600">Sem {{ $s->semester ?? '-' }} / {{ $s->age ?? '-' }} thn</td>
                            <td class="py-3 px-3">
                                @if($mkBelajar->isNotEmpty())
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($mkBelajar as $sk)
                                            <span class="text-[11px] font-bold bg-sky-50 text-[#1976D2] border border-sky-200 px-2 py-0.5 rounded">{{ $sk->course->name ?? 'MK' }}</span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-slate-400 italic">Belum memilih MK</span>
                                @endif
                            <a href="{{ route('admin.students.show', $s->id) }}" class="inline-block px-3 py-1.5 rounded-xl bg-[#1677D2] hover:bg-[#14213D] text-white text-xs font-extrabold">Lihat Profil</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-6 text-center text-slate-400">Belum ada akun user mahasiswa terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection