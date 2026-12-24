@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Pengaturan Keahlian & Jadwal Luang</h1>
        <p class="text-sm text-slate-500 mt-1">Tentukan mata kuliah yang Anda kuasai (beserta nilai transkrip) dan mata kuliah yang membutuhkan bantuan.</p>
    </div>

    <form method="POST" action="{{ route('profile.skills.update') }}" class="space-y-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Mastered --}}
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                    <h2 class="font-extrabold text-base text-slate-900">Mata Kuliah Dikuasai (Mastered)</h2>
                </div>
                <p class="text-xs text-slate-500 mb-4">Nilai minimal <strong>A-</strong> memenuhi syarat pengajuan mentor terverifikasi.</p>

                <div class="space-y-2.5">
                    @foreach($courses as $course)
                        @php
                            $masteredSkill = $user->skills->where('course_id', $course->id)->where('type', 'mastered')->first();
                            $selectedGrade = old("grades.{$course->id}", $masteredSkill->grade ?? 'A-');
                            $checked = in_array($course->id, old('mastered_courses', $masteredSkill ? [$course->id] : []));
                        @endphp
                        <div class="flex items-center justify-between gap-3 p-3 rounded-xl border {{ $checked ? 'border-emerald-300 bg-emerald-50/40' : 'border-slate-200 hover:bg-slate-50' }} transition">
                            <label class="flex items-center gap-2.5 cursor-pointer flex-1">
                                <input type="checkbox" name="mastered_courses[]" value="{{ $course->id }}" {{ $checked ? 'checked' : '' }} class="rounded text-emerald-600 focus:ring-emerald-500">
                                <div>
                                    <span class="text-xs font-bold text-slate-400 block">{{ $course->code }}</span>
                                    <span class="text-sm font-semibold text-slate-800">{{ $course->name }}</span>
                                </div>
                            </label>
                            <select name="grades[{{ $course->id }}]" class="border border-slate-300 bg-white rounded-lg px-2.5 py-1.5 text-xs font-bold text-slate-700">
                                @foreach($grades as $gradeOption)
                                    <option value="{{ $gradeOption }}" {{ $selectedGrade === $gradeOption ? 'selected' : '' }}>Nilai {{ $gradeOption }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Needed --}}
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                    <h2 class="font-extrabold text-base text-slate-900">Mata Kuliah Dibutuhkan (Needed)</h2>
                </div>
                <p class="text-xs text-slate-500 mb-4">Pilih mata kuliah yang sedang Anda pelajari dan butuh partner diskusi.</p>

                <div class="space-y-2.5">
                    @foreach($courses as $course)
                        @php
                            $isNeeded = $user->skills->where('course_id', $course->id)->where('type', 'needed')->isNotEmpty();
                            $checkedNeeded = in_array($course->id, old('needed_courses', $isNeeded ? [$course->id] : []));
                        @endphp
                        <label class="flex items-center gap-2.5 p-3 rounded-xl border {{ $checkedNeeded ? 'border-rose-300 bg-rose-50/40' : 'border-slate-200 hover:bg-slate-50' }} transition cursor-pointer">
                            <input type="checkbox" name="needed_courses[]" value="{{ $course->id }}" {{ $checkedNeeded ? 'checked' : '' }} class="rounded text-rose-600 focus:ring-rose-500">
                            <div>
                                <span class="text-xs font-bold text-slate-400 block">{{ $course->code }}</span>
                                <span class="text-sm font-semibold text-slate-800">{{ $course->name }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Tambah Slot Jadwal --}}
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
            <h2 class="font-extrabold text-base text-slate-900">Tambah Slot Jadwal Luang Baru</h2>
            <p class="text-xs text-slate-500 mt-0.5 mb-4">Opsional — biarkan kosong jika Anda hanya ingin memperbarui daftar mata kuliah.</p>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Hari</label>
                    <select name="day_of_week" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm bg-white">
                        <option value="">-- Tidak tambah slot --</option>
                        @foreach($days as $day)
                            <option value="{{ $day }}" {{ old('day_of_week') === $day ? 'selected' : '' }}>{{ $day }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Jam Mulai</label>
                    <input type="time" name="start_time" value="{{ old('start_time') }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Jam Selesai</label>
                    <input type="time" name="end_time" value="{{ old('end_time') }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-sm transition">
                    Simpan Perubahan Profil
                </button>
            </div>
        </div>
    </form>

    {{-- Daftar Jadwal Tersimpan --}}
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <h2 class="font-extrabold text-base text-slate-900 mb-3">Slot Jadwal Luang Tersimpan</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
            @forelse($user->availabilities as $slot)
                <div class="flex items-center justify-between p-3.5 rounded-xl border border-slate-200 bg-slate-50/70">
                    <div>
                        <span class="text-xs font-extrabold uppercase tracking-wider text-indigo-600 block">{{ $slot->day_of_week }}</span>
                        <span class="text-sm font-bold text-slate-800">{{ substr($slot->start_time, 0, 5) }} – {{ substr($slot->end_time, 0, 5) }}</span>
                    </div>
                    <form method="POST" action="{{ route('profile.availabilities.destroy', $slot) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-bold text-rose-600 hover:bg-rose-50 px-2.5 py-1.5 rounded-lg transition">
                            Hapus
                        </button>
                    </form>
                </div>
            @empty
                <p class="text-sm text-slate-500 col-span-full">Belum ada slot jadwal luang tersimpan.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection