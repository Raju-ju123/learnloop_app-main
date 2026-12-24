<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnLoop — Peer-to-Peer Campus Learning</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased flex">
    <!-- Sidebar Desktop -->
    <aside class="hidden lg:flex lg:flex-col lg:w-64 lg:fixed lg:inset-y-0 bg-white border-r border-slate-200/80 z-30">
        <div class="h-16 px-6 flex items-center gap-3 border-b border-slate-100">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 text-white flex items-center justify-center font-extrabold text-lg shadow-sm">
                L
            </div>
            <div>
                <span class="text-lg font-extrabold text-slate-900 tracking-tight block leading-none">Learn<span class="text-indigo-600">Loop</span></span>
                <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Campus MVP</span>
            </div>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-1.5 text-xs font-bold overflow-y-auto">
            <p class="px-3 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-2">Menu Utama</p>
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                <span>Dashboard</span>
            </a>
            <a href="{{ route('matching.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('matching.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                <span>Study Match (1-on-1)</span>
            </a>
            <a href="{{ route('sessions.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('sessions.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                <span>Sesi Mentor</span>
            </a>
            <a href="{{ route('profile.skills.edit') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('profile.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                <span>Skill & Jadwal</span>
            </a>
            @if(auth()->user()?->role === 'admin')
                <div class="pt-4 mt-4 border-t border-slate-100">
                    <p class="px-3 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-2">Kaprodi / Admin</p>
                    <a href="{{ route('admin.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                        <span>Panel Admin & Audit</span>
                    </a>
                </div>
            @endif
        </nav>
        <div class="p-4 border-t border-slate-100 bg-slate-50/60">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-extrabold text-xs shrink-0">
                    {{ strtoupper(substr(auth()->user()?->name ?? 'U', 0, 2)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-bold text-slate-900 truncate">{{ auth()->user()?->name }}</p>
                    <p class="text-[11px] text-slate-500 capitalize">{{ auth()->user()?->role ?? 'Mahasiswa' }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-center text-xs font-bold text-rose-600 bg-white hover:bg-rose-50 py-2 rounded-xl border border-rose-200 transition cursor-pointer">
                    Keluar Akun
                </button>
            </form>
        </div>
    </aside>
    <!-- Main Wrapper -->
    <div class="flex-1 lg:pl-64 flex flex-col min-w-0">
        <!-- Topbar Mobile -->
        <header class="lg:hidden bg-white border-b border-slate-200 px-4 h-14 flex items-center justify-between sticky top-0 z-20">
            <a href="{{ route('dashboard') }}" class="font-extrabold text-base text-slate-900">
                Learn<span class="text-indigo-600">Loop</span>
            </a>
            <div class="flex items-center gap-1.5 text-xs font-bold">
                <a href="{{ route('dashboard') }}" class="px-2.5 py-1.5 rounded-lg bg-slate-100 text-slate-700">Home</a>
                <a href="{{ route('matching.index') }}" class="px-2.5 py-1.5 rounded-lg bg-slate-100 text-slate-700">Match</a>
                <a href="{{ route('sessions.index') }}" class="px-2.5 py-1.5 rounded-lg bg-slate-100 text-slate-700">Mentor</a>
                <a href="{{ route('profile.skills.edit') }}" class="px-2.5 py-1.5 rounded-lg bg-slate-100 text-slate-700">Skill</a>
                @if(auth()->user()?->role === 'admin')
                    <a href="{{ route('admin.index') }}" class="px-2.5 py-1.5 rounded-lg bg-amber-100 text-amber-800">Admin</a>
                @endif
            </div>
        </header>
        <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-8 py-8">
            @if(session('success'))
                <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold">
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold">
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
