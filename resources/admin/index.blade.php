@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div>
        <span class="text-xs font-bold uppercase tracking-wider text-amber-600">Admin & Kaprodi Control Center</span>
        <h1 class="text-2xl font-extrabold text-slate-900 mt-0.5">Panel Verifikasi Mentor & Evaluasi Anonim</h1>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Study Match</p>
            <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $stats['total_matches'] }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Match Selesai</p>
            <p class="text-3xl font-extrabold text-emerald-600 mt-2">{{ $stats['completed_matches'] }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pendaftar Sesi</p>
            <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $stats['total_registrations'] }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Check-In Tervalidasi</p>
            <p class="text-3xl font-extrabold text-indigo-600 mt-2">{{ $stats['checked_in_count'] }}</p>
        </div>
    </div>

    {{-- Tabel Verifikasi Calon Mentor --}}
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <h2 class="text-lg font-extrabold text-slate-900 mb-1">Verifikasi Calon Mentor (Syarat Nilai Minimal A-)</h2>
        <p class="text-xs text-slate-500 mb-4">Hanya mahasiswa dengan klaim nilai transkrip A atau A- yang tampil pada daftar verifikasi.</p>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-xs font-bold uppercase tracking-wider text-slate-500 bg-slate-50">
                        <th class="p-3 rounded-tl-xl">Mahasiswa</th>
                        <th class="p-3">Keahlian & Nilai Transkrip</th>
                        <th class="p-3 text-right rounded-tr-xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pendingMentors as $candidate)
                        <tr class="hover:bg-slate-50/70">
                            <td class="p-3">
                                <p class="font-bold text-slate-900">{{ $candidate->name }}</p>
                                <p class="text-xs text-slate-500">NIM {{ $candidate->nim }}</p>
                            </td>
                            <td class="p-3">
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($candidate->masteredSkills as $skill)
                                        <span class="text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200 px-2.5 py-0.5 rounded-md">
                                            {{ $skill->course->name }} ({{ $skill->grade }})
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="p-3 text-right">
                                <form method="POST" action="{{ route('admin.mentors.verify', $candidate) }}">
                                    @csrf
                                    <button class="bg-emerald-600 hover:bg-emerald-700 text-white px-3.5 py-1.5 rounded-xl text-xs font-bold shadow-sm transition">
                                        ✓ Setujui Mentor
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="p-6 text-center text-sm text-slate-500">Tidak ada calon mentor yang memenuhi syarat menunggu verifikasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tabel Log Feedback Anonim --}}
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">Log Feedback Anonim</h2>
                <p class="text-xs text-slate-500">Identitas pengirim dan komentar tertulis terkunci khusus Admin / Kaprodi.</p>
            </div>
            <span class="text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200 px-3 py-1 rounded-full">
                🔒 Confidential Access
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-xs font-bold uppercase tracking-wider text-slate-500 bg-slate-50">
                        <th class="p-3 rounded-tl-xl">Pengirim (Rahasia)</th>
                        <th class="p-3">Penerima</th>
                        <th class="p-3">Jenis</th>
                        <th class="p-3">Rating</th>
                        <th class="p-3 rounded-tr-xl">Komentar Tertulis</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($feedbacks as $fb)
                        <tr class="hover:bg-slate-50/70">
                            <td class="p-3 font-semibold text-slate-800">{{ $fb->sender->name }}</td>
                            <td class="p-3 text-slate-700">{{ $fb->recipient->name }}</td>
                            <td class="p-3 uppercase text-xs font-bold text-slate-500">{{ $fb->target_type }}</td>
                            <td class="p-3 font-extrabold text-amber-500">{{ $fb->rating }} ★</td>
                            <td class="p-3 text-slate-600">{{ $fb->comment ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-sm text-slate-500">Belum ada feedback yang masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection