@extends('layouts.app')
@section('content')
<div class="max-w-3xl mx-auto py-8 px-4 space-y-6">
    <!-- Hero 3D Khusus User -->
    <div class="card-3d p-6 sm:p-7 bg-gradient-to-r from-[#1565C0] via-[#1976D2] to-indigo-700 text-white border-0">
        <span class="inline-block text-[10px] font-extrabold uppercase tracking-widest bg-white/15 px-3 py-1 rounded-full">LearnLoop 3D Campus</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight mt-2">Portal Mahasiswa (User)</h1>
@php
    $uMatch = auth()->user();
    $uTokens = function_exists('learnloop_extract_user_tokens') ? learnloop_extract_user_tokens($uMatch) : [];
@endphp
        <p class="text-xs sm:text-sm text-sky-100 mt-1">Pendaftaran mandiri khusus akun <strong>User</strong>. Akun Mentor didaftarkan langsung oleh Admin Prodi.</p>
    </div>
    @if(session('success'))
        <div class="rounded-xl bg-emerald-600 border-b-4 border-emerald-800 text-white px-4 py-3 text-xs font-bold shadow-md">✓ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-xl bg-rose-600 border-b-4 border-rose-800 text-white px-4 py-3 text-xs font-bold shadow-md">! {{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="rounded-xl bg-rose-600 border-b-4 border-rose-800 text-white px-4 py-3 text-xs shadow-md">
            <ul class="list-disc list-inside space-y-0.5 font-semibold">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <!-- 3 Tab: Login User, Daftar Akun User Mandiri, & Login Mentor -->
    <div class="grid grid-cols-3 gap-2.5">
        <button type="button" onclick="switchTab('login-user')" id="tab-login-user" class="portal-tab btn-3d py-2.5 px-3 rounded-xl text-xs font-extrabold bg-[#1976D2] border-blue-900 text-white cursor-pointer">Login User</button>
        <button type="button" onclick="switchTab('register-user')" id="tab-register-user" class="portal-tab btn-3d py-2.5 px-3 rounded-xl text-xs font-extrabold bg-white border-slate-300 text-slate-700 cursor-pointer">Daftar Akun User</button>
        <button type="button" onclick="switchTab('login-mentor')" id="tab-login-mentor" class="portal-tab btn-3d py-2.5 px-3 rounded-xl text-xs font-extrabold bg-white border-slate-300 text-slate-700 cursor-pointer">Login Mentor</button>
    </div>
    <!-- 1. LOGIN USER -->
    <div id="panel-login-user" class="portal-panel card-3d p-6 sm:p-7">
        <h2 class="text-lg font-extrabold text-slate-900 mb-1">Login Akun User</h2>
        <p class="text-xs text-slate-500 mb-5">Masuk untuk mengatur mata kuliah yang dibutuhkan, jadwal luang, dan mencari partner belajar.</p>
        <form method="POST" action="{{ route('portal.login') }}" class="space-y-4 max-w-md">
            @csrf
            <input type="hidden" name="login_type" value="user">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm bg-white">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Password</label>
                <input type="password" name="password" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm bg-white">
            </div>
            <button type="submit" class="btn-3d bg-[#1976D2] hover:bg-blue-700 border-blue-900 text-white px-5 py-2.5 rounded-xl text-xs font-extrabold cursor-pointer">Masuk sebagai User</button>
        </form>
    </div>
    <!-- 2. DAFTAR AKUN USER MANDIRI -->
    <div id="panel-register-user" class="portal-panel card-3d p-6 sm:p-7 hidden">
        <h2 class="text-lg font-extrabold text-slate-900 mb-1">Pendaftaran Akun User Baru</h2>
        <p class="text-xs text-slate-500 mb-5">Isi data mahasiswa Anda untuk mendaftar akun User secara mandiri.</p>
        <form method="POST" action="{{ route('portal.register.user') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm bg-white">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">NIM</label>
                <input type="text" name="nim" value="{{ old('nim') }}" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm bg-white">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm bg-white">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Semester</label>
                    <input type="number" name="semester" min="1" max="14" value="{{ old('semester', 3) }}" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm bg-white">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Umur</label>
                    <input type="number" name="age" min="15" max="60" value="{{ old('age', 19) }}" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm bg-white">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Password</label>
                <input type="password" name="password" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm bg-white">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm bg-white">
            </div>
            <div class="sm:col-span-2 pt-2">
                <button type="submit" class="btn-3d bg-emerald-600 hover:bg-emerald-700 border-emerald-900 text-white px-6 py-2.5 rounded-xl text-xs font-extrabold cursor-pointer">Daftar Akun User</button>
            </div>
        </form>
    </div>
    <!-- 3. LOGIN MENTOR (Akun Didaftarkan oleh Admin) -->
    <div id="panel-login-mentor" class="portal-panel card-3d p-6 sm:p-7 hidden">
        <h2 class="text-lg font-extrabold text-slate-900 mb-1">Login Akun Mentor</h2>
        <p class="text-xs text-slate-500 mb-5">Masuk menggunakan akun Mentor yang sudah didaftarkan oleh Admin Prodi.</p>
        <form method="POST" action="{{ route('portal.login') }}" class="space-y-4 max-w-md">
            @csrf
            <input type="hidden" name="login_type" value="mentor">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm bg-white">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Password</label>
                <input type="password" name="password" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm bg-white">
            </div>
            <button type="submit" class="btn-3d bg-indigo-600 hover:bg-indigo-700 border-indigo-900 text-white px-5 py-2.5 rounded-xl text-xs font-extrabold cursor-pointer">Masuk sebagai Mentor</button>
        </form>
    </div>
</div>
<script>
function switchTab(name) {
    document.querySelectorAll('.portal-panel').forEach(p => p.classList.add('hidden'));
    document.querySelectorAll('.portal-tab').forEach(b => {
        b.classList.remove('bg-[#1976D2]', 'border-blue-900', 'text-white');
        b.classList.add('bg-white', 'border-slate-300', 'text-slate-700');
    });
    document.getElementById('panel-' + name).classList.remove('hidden');
    const activeBtn = document.getElementById('tab-' + name);
    activeBtn.classList.remove('bg-white', 'border-slate-300', 'text-slate-700');
    activeBtn.classList.add('bg-[#1976D2]', 'border-blue-900', 'text-white');
}
</script>
@endsection