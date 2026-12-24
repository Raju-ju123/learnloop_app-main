<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnLoop — Portal Peer-to-Peer Study &amp; Mentoring</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --ll-navy: #14213D;
            --ll-primary: #1677D2;
            --ll-bg: #F4F7FC;
        }
        body {
            background-color: var(--ll-bg);
            font-family: 'Plus Jakarta Sans', 'Inter', ui-sans-serif, system-ui, sans-serif;
            min-height: 100vh;
            color: #0f172a;
            overflow-x: hidden;
        }
        .card-3d {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(20, 33, 61, 0.04);
        }
        .btn-3d {
            border-radius: 12px;
            transition: transform 0.12s ease, filter 0.15s ease;
        }
        .btn-3d:active {
            transform: translateY(1px);
        }
        .sidebar-3d {
            background: linear-gradient(180deg, #0f172a 0%, #162544 55%, #0f172a 100%);
            box-shadow: 6px 0 28px -6px rgba(15, 23, 42, 0.35);
            transition: width 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }
        #app-sidebar.is-collapsed {
            width: 5.25rem;
        }
        #app-sidebar.is-collapsed .sb-hide {
            display: none !important;
        }
        .topbar-3d {
            background: linear-gradient(90deg, #0d47a1 0%, #1976d2 55%, #1565c0 100%);
            box-shadow: 0 6px 20px -4px rgba(13, 71, 161, 0.45);
        }
    </style>
</head>
<body class="antialiased selection:bg-sky-200 selection:text-slate-900">
@if(auth()->check())
    <div id="sidebar-backdrop" onclick="toggleSidebar(false)" class="fixed inset-0 z-30 bg-slate-950/50 hidden lg:hidden"></div>
    <div class="min-h-screen flex items-stretch">
        <aside id="app-sidebar" class="sidebar-3d fixed lg:sticky top-0 left-0 z-40 h-screen w-64 shrink-0 text-slate-200 flex flex-col justify-between overflow-y-auto -translate-x-full lg:translate-x-0 transition-transform duration-200">
            <div>
                <div class="sb-hide p-5 flex flex-col items-center text-center gap-2.5 border-b border-white/10">
                    <div style="width:64px;height:64px;border-radius:9999px;" class="w-16 h-16 rounded-full bg-gradient-to-br from-[#1677D2] to-[#0F172A] border-2 border-sky-300/70 shadow-md flex items-center justify-center shrink-0">
                        <span class="text-lg font-extrabold tracking-wide text-white leading-none select-none">
                            @php
                                $uName = auth()->user()->name ?? 'User';
                                $parts = preg_split('/\s+/', trim($uName));
                                $initials = strtoupper(substr($parts[0] ?? 'U', 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : substr($parts[0] ?? 'S', 1, 1)));
                            @endphp
                            {{ $initials ?: 'US' }}
                        </span>
                    </div>
                    <p class="text-[17px] font-extrabold text-white leading-snug">
                        {{ auth()->user()->name }}
                    </p>
                    <span class="inline-block text-[11px] font-bold tracking-wide text-sky-100 bg-white/10 border border-white/15 px-3 py-1 rounded-full">
                        NIM {{ auth()->user()->nim ?? '-' }}
                    </span>
                    <div class="flex items-center justify-center gap-1.5 text-[12px] font-bold tracking-wide text-emerald-400">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 inline-block"></span>
                        <span>STATUS {{ strtoupper(auth()->user()->role ?? 'STUDENT') }}: AKTIF</span>
                    </div>
                </div>
                <nav class="py-3 px-2.5 space-y-1 text-xs font-semibold">
                    <p class="sb-hide px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-widest text-slate-400">NAVIGASI {{ strtoupper(auth()->user()->role ?? 'STUDENT') }}</p>

                    @if(auth()->user()->role === 'admin')
                        <div class="space-y-4">
                            <div class="space-y-1">
                                <p class="px-3.5 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">MENU UTAMA</p>
                                <a href="{{ route('admin.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.index') ? 'bg-[#1677D2] text-white shadow' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                    <span class="flex items-center gap-2.5">
                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                        <span class="sb-hide">Dashboard</span>
                                    </span>
                                    <span class="sb-hide text-[9px] font-extrabold uppercase bg-amber-400 text-slate-900 px-1.5 py-0.5 rounded">PRODI</span>
                                </a>
                                <a href="{{ route('admin.notifications') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.notifications') ? 'bg-[#1677D2] text-white shadow' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                    <span class="flex items-center gap-2.5">
                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V4a2 2 0 10-4 0v1.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                        <span class="sb-hide">Notifikasi</span>
                                    </span>
                                    <span class="sb-hide text-[9px] font-extrabold uppercase bg-rose-500 text-white px-1.5 py-0.5 rounded">NEW</span>
                                </a>
                            </div>
                            <div class="space-y-1">
                                <p class="px-3.5 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">MANAJEMEN DATA</p>
                                <a href="{{ route('admin.mentors.create') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.mentors.create') ? 'bg-[#1677D2] text-white shadow' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                    <span class="flex items-center gap-2.5">
                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                                        <span class="sb-hide">Tambah Akun Mentor</span>
                                    </span>
                                </a>
                                <a href="{{ route('admin.mentors') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.mentors') ? 'bg-[#1677D2] text-white shadow' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                    <span class="flex items-center gap-2.5">
                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                                        <span class="sb-hide">Data Mentor</span>
                                    </span>
                                </a>
                                <a href="{{ route('admin.users') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.users') ? 'bg-[#1677D2] text-white shadow' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                    <span class="flex items-center gap-2.5">
                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        <span class="sb-hide">Data Mahasiswa</span>
                                    </span>
                                </a>
                            </div>
                        </div>
                    @elseif(auth()->user()->role === 'mentor')
                        @php
                            $sbMentorId = auth()->id();
                            $sbPendingCount = \Illuminate\Support\Facades\Schema::hasColumn('session_registrations', 'status')
                                ? \App\Models\SessionRegistration::whereHas('session', fn ($q) => $q->where('mentor_id', $sbMentorId))->where('status', 'pending')->count()
                                : 0;
                        @endphp
                        <div class="space-y-4">
                            <div class="space-y-1">
                                <p class="px-3.5 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">MENU UTAMA</p>
                                <a href="{{ route('dashboard') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('dashboard') || request()->routeIs('mentor.dashboard') ? 'bg-[#1677D2] text-white shadow' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                    <span class="flex items-center gap-2.5">
                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                        <span class="sb-hide">Dashboard</span>
                                    </span>
                                    <span class="sb-hide text-[9px] font-extrabold uppercase bg-amber-400 text-slate-900 px-1.5 py-0.5 rounded">MENTOR</span>
                                </a>
                                <a href="{{ route('mentor.notifications') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('mentor.notifications') ? 'bg-[#1677D2] text-white shadow' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                    <span class="flex items-center gap-2.5">
                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V4a2 2 0 10-4 0v1.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                        <span class="sb-hide">Notifikasi</span>
                                    </span>
                                    <span class="sb-hide text-[9px] font-extrabold uppercase bg-rose-500 text-white px-1.5 py-0.5 rounded">{{ $sbPendingCount > 0 ? $sbPendingCount : 'NEW' }}</span>
                                </a>
                                <a href="{{ route('mentor.profile.edit') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('mentor.profile.*') ? 'bg-[#1677D2] text-white shadow' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                    <span>✏️</span>
                                    <span class="sb-hide">Edit Profil</span>
                                </a>
                            </div>
                            <div class="space-y-1">
                                <p class="px-3.5 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">MANAJEMEN DATA</p>
                                <a href="{{ route('sessions.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('sessions.*') ? 'bg-[#1677D2] text-white shadow' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                    <span class="flex items-center gap-2.5">
                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span class="sb-hide">Kelola Sesi Mentoring</span>
                                    </span>
                                </a>
                                <a href="{{ route('chat.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('chat.*') ? 'bg-[#1677D2] text-white shadow' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                    <span>💬</span>
                                    <span class="sb-hide">Chat</span>
                                </a>
                            </div>
                        </div>
                    @else
                        @php
                            $uidNav = auth()->id();
                            $hasNotifHidden = \Illuminate\Support\Facades\Schema::hasColumn('session_registrations', 'student_notif_hidden');
                            $stBadgeCount = \App\Models\SessionRegistration::where('student_id', $uidNav)
                                ->when($hasNotifHidden, fn ($q) => $q->where(fn ($sub) => $sub->where('student_notif_hidden', false)->orWhereNull('student_notif_hidden')))
                                ->count();
                            $partnerCountNav = \Illuminate\Support\Facades\Schema::hasTable('study_matches')
                                ? \App\Models\StudyMatch::where(fn ($q) => $q->where('student_a_id', $uidNav)->orWhere('student_b_id', $uidNav))
                                    ->whereIn('status', ['accepted', 'approved'])
                                    ->count()
                                : 0;
                            $sessionCountNav = \Illuminate\Support\Facades\Schema::hasColumn('session_registrations', 'status')
                                ? \App\Models\SessionRegistration::where('student_id', $uidNav)->whereIn('status', ['accepted', 'approved'])->count()
                                : \App\Models\SessionRegistration::where('student_id', $uidNav)->count();
                            $totalContactsNav = $partnerCountNav + $sessionCountNav;
                        @endphp
                        <div class="space-y-4">
                            <div class="space-y-1">
                                <p class="px-3.5 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">MENU UTAMA</p>
                                <a href="{{ route('dashboard') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('dashboard') ? 'bg-[#1677D2] text-white shadow' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                    <span class="flex items-center gap-2.5">
                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                        <span class="sb-hide">Dashboard Belajar</span>
                                    </span>
                                </a>
                                <a href="{{ route('student.notifications') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('student.notifications') ? 'bg-[#1677D2] text-white shadow' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                    <span class="flex items-center gap-2.5">
                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                        <span class="sb-hide">Notifikasi</span>
                                    </span>
                                    @if($stBadgeCount > 0)
                                        <span class="sb-hide text-[10px] font-extrabold bg-rose-500 text-white px-2 py-0.5 rounded-md">{{ $stBadgeCount }}</span>
                                    @endif
                                </a>
                                <a href="{{ route('student.profile.edit') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('student.profile.*') ? 'bg-[#1677D2] text-white shadow' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    <span class="sb-hide">Edit Profil</span>
                                </a>
                            </div>
                            <div class="space-y-1">
                                <p class="px-3.5 pt-2 pb-1 text-[10px] font-extrabold tracking-wider text-slate-400 uppercase">BELAJAR &amp; PARTNER</p>
                                <a href="{{ route('student.partners') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('student.partners') || request()->routeIs('matching.*') ? 'bg-[#1677D2] text-white shadow' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                    <span class="flex items-center gap-2.5">
                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        <span class="sb-hide">Cari Partner</span>
                                    </span>
                                </a>
                                <a href="{{ route('sessions.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('sessions.*') ? 'bg-[#1677D2] text-white shadow' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                    <span class="flex items-center gap-2.5">
                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                                        <span class="sb-hide">Cari Mentor</span>
                                    </span>
                                </a>
                                <a href="{{ route('chat.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('chat.*') ? 'bg-[#1677D2] text-white shadow' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                    <span class="flex items-center gap-2.5">
                                        <span>💬</span>
                                        <span class="sb-hide">Chat</span>
                                    </span>
                                    @if($totalContactsNav > 0)
                                        <span class="sb-hide px-2 py-0.5 text-[10px] font-extrabold rounded-full bg-emerald-400 text-[#14213D]">{{ $totalContactsNav }}</span>
                                    @endif
                                </a>
                            </div>
                        </div>
                    @endif
                </nav>
            </div>
            <div class="sb-hide p-4 border-t border-white/10 text-[11px] text-slate-400">
                <p class="font-bold text-slate-200">LearnLoop 3D Campus</p>
                <p class="mt-0.5">Peer-to-Peer Study &amp; Mentoring</p>
            </div>
        </aside>
        <div class="flex-1 flex flex-col min-w-0">
            <header class="topbar-3d text-white h-14 px-4 lg:px-6 flex items-center justify-between sticky top-0 z-20">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="handleSidebarToggle()" title="Buka/Tutup Sidebar"
                            class="btn-3d bg-white/15 hover:bg-white/25 border border-white/25 p-2 rounded-xl text-white focus:outline-none cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <span class="font-extrabold tracking-wide text-sm uppercase">LEARNLOOP PORTAL AKADEMIK</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-3d bg-rose-500 hover:bg-rose-600 border-b-2 border-rose-800 text-white text-xs font-bold px-3.5 py-1.5 rounded-xl cursor-pointer">
                        Logout
                    </button>
                </form>
            </header>
            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                @if(session('success'))
                    <div class="mb-5 rounded-xl bg-emerald-600 border-b-4 border-emerald-800 text-white px-4 py-3 text-xs font-bold shadow-md">
                        ✓ {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-5 rounded-xl bg-rose-600 border-b-4 border-rose-800 text-white px-4 py-3 text-xs font-bold shadow-md">
                        ! {{ session('error') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-5 rounded-xl bg-rose-600 border-b-4 border-rose-800 text-white px-4 py-3 text-xs shadow-md">
                        <ul class="list-disc list-inside space-y-0.5 font-semibold">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </main>
            <footer class="border-t border-slate-200/80 bg-white/75 px-6 py-3.5 text-[11px] text-slate-500 flex flex-wrap items-center justify-between gap-2">
                <span><strong class="text-slate-700">LearnLoop</strong> — Sistem Peer-to-Peer Study Matching &amp; Verified Campus Mentoring</span>
                <span>3 Role Portal &bull; User, Mentor &amp; Admin</span>
            </footer>
        </div>
    </div>
@else
    <main class="min-h-screen">
        @yield('content')
    </main>
@endif
<script>
function isDesktop() {
    return window.innerWidth >= 1024;
}
function toggleSidebar(forceOpen = null) {
    const sidebar = document.getElementById('app-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    if (!sidebar) return;
    if (isDesktop()) {
        if (forceOpen === true) {
            sidebar.classList.remove('is-collapsed');
        } else if (forceOpen === false) {
            sidebar.classList.add('is-collapsed');
        } else {
            sidebar.classList.toggle('is-collapsed');
        }
        if (backdrop) backdrop.classList.add('hidden');
    } else {
        const willOpen = forceOpen !== null ? forceOpen : sidebar.classList.contains('-translate-x-full');
        if (willOpen) {
            sidebar.classList.remove('-translate-x-full');
            if (backdrop) backdrop.classList.remove('hidden');
        } else {
            sidebar.classList.add('-translate-x-full');
            if (backdrop) backdrop.classList.add('hidden');
        }
    }
}
function handleSidebarToggle() {
    toggleSidebar(null);
}
window.addEventListener('resize', () => {
    const sidebar = document.getElementById('app-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    if (!sidebar) return;
    if (isDesktop()) {
        sidebar.classList.remove('-translate-x-full');
        if (backdrop) backdrop.classList.add('hidden');
    } else {
        sidebar.classList.remove('is-collapsed');
        sidebar.classList.add('-translate-x-full');
    }
});
</script>
</body>
</html>
