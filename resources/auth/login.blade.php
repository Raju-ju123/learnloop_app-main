<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — LearnLoop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-4 antialiased">
    <div class="w-full max-w-md">
        <div class="text-center mb-6">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-600 to-violet-600 text-white flex items-center justify-center font-extrabold text-2xl mx-auto shadow-md">
                L
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 mt-3 tracking-tight">Learn<span class="text-indigo-600">Loop</span></h1>
            <p class="text-xs text-slate-500 mt-1">Peer-to-Peer Study Matching & Verified Campus Mentoring</p>
        </div>

        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/80 shadow-sm">
            @if ($errors->any())
                <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Email Kampus</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="nama@ubbg.ac.id"
                           class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Password</label>
                    <input id="password" type="password" name="password" required
                           placeholder="••••••••"
                           class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center gap-2 text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded text-indigo-600">
                        <span>Ingat saya</span>
                    </label>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="font-bold text-indigo-600 hover:underline">Daftar akun baru</a>
                    @endif
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 rounded-xl text-sm font-bold shadow-sm transition">
                    Masuk ke LearnLoop
                </button>
            </form>

            <div class="mt-6 pt-4 border-t border-slate-100 text-[11px] text-slate-500 space-y-1">
                <p class="font-bold text-slate-700">Akun Demo Cepat (Password: <code class="bg-slate-100 px-1.5 py-0.5 rounded">password</code>):</p>
                <p>• Mahasiswa: <code class="text-indigo-600">andi@ubbg.ac.id</code> / <code class="text-indigo-600">budi@ubbg.ac.id</code></p>
                <p>• Mentor: <code class="text-indigo-600">sari@ubbg.ac.id</code> · Admin: <code class="text-indigo-600">admin@ubbg.ac.id</code></p>
            </div>
        </div>
    </div>
</body>
</html>