<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin Portal | HELIOS Banquet Hall</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Syncopate:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0B0B0C] text-[#F4F4F5] font-['Plus_Jakarta_Sans',sans-serif] min-h-screen flex items-center justify-center p-4 relative overflow-hidden">

    <!-- Ambient Glow Background -->
    <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-[#D4AF37]/10 blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-32 w-96 h-96 rounded-full bg-[#D4AF37]/10 blur-3xl pointer-events-none"></div>

    <div class="max-w-md w-full relative z-10">
        <!-- Brand Header -->
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-block group mb-4">
                <img src="{{ asset('images/logo.png') }}" alt="HELIOS" class="h-16 w-auto mx-auto object-contain filter drop-shadow-[0_0_15px_rgba(212,175,55,0.4)] group-hover:scale-105 transition-transform">
            </a>
            <h1 class="font-['Cinzel',serif] text-2xl font-bold tracking-widest text-[#F5D77F]">HELIOS RESTAURANT</h1>
            <p class="font-['Syncopate',sans-serif] text-[9px] tracking-[0.35em] text-[#A1A1AA] uppercase mt-1">BACK-OFFICE MANAGEMENT PORTAL</p>
        </div>

        <!-- Login Card -->
        <div class="rounded-3xl bg-[#121214] border border-[#D4AF37]/35 p-8 shadow-[0_15px_50px_rgba(0,0,0,0.8)] backdrop-blur-xl">
            <h2 class="font-['Cinzel',serif] text-lg font-bold text-white mb-2">Autentikasi Staf &amp; Admin</h2>
            <p class="text-xs text-[#A1A1AA] mb-6">Masukkan kredensial resmi untuk mengakses dashboard manajemen reservasi.</p>

            @if(session('info'))
            <div class="mb-5 p-3.5 rounded-xl bg-blue-500/15 border border-blue-500/30 text-blue-300 text-xs flex items-center gap-2">
                <i class="fa-solid fa-circle-info"></i>
                <span>{{ session('info') }}</span>
            </div>
            @endif

            @if($errors->any())
            <div class="mb-5 p-3.5 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-300 text-xs">
                @foreach($errors->all() as $error)
                    <p class="flex items-center gap-2"><i class="fa-solid fa-circle-xmark"></i> {{ $error }}</p>
                @endforeach
            </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Email Admin</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-zinc-500">
                            <i class="fa-solid fa-envelope text-xs"></i>
                        </span>
                        <input type="email" id="email" name="email" value="{{ old('email', 'admin@helios.com') }}" required 
                               class="w-full pl-10 pr-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white placeholder-zinc-500 focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] text-xs outline-none transition-all">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-zinc-500">
                            <i class="fa-solid fa-lock text-xs"></i>
                        </span>
                        <input type="password" id="password" name="password" required placeholder="••••••••"
                               class="w-full pl-10 pr-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white placeholder-zinc-500 focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] text-xs outline-none transition-all">
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center gap-2 text-[#A1A1AA] cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-zinc-700 bg-zinc-900 text-[#D4AF37] focus:ring-0">
                        <span>Ingat Sesi Saya</span>
                    </label>
                </div>

                <button type="submit" class="w-full py-3.5 rounded-full bg-gradient-to-r from-[#F5D77F] via-[#D4AF37] to-[#997A2E] text-black font-bold text-xs uppercase tracking-widest hover:shadow-[0_4px_25px_rgba(212,175,55,0.4)] transition-all">
                    Masuk ke Dashboard
                </button>
            </form>

            <!-- Test Credentials Hint Box -->
            <div class="mt-6 pt-5 border-t border-zinc-800 text-[11px] text-[#A1A1AA] bg-[#0B0B0C] p-3 rounded-xl border border-zinc-800">
                <p class="font-semibold text-[#F5D77F] mb-1"><i class="fa-solid fa-key mr-1"></i> Demo Admin Account:</p>
                <p>Email: <code class="text-white">admin@helios.com</code></p>
                <p>Password: <code class="text-white">password</code></p>
            </div>
        </div>

        <div class="text-center mt-6">
            <a href="{{ route('home') }}" class="text-xs text-zinc-500 hover:text-[#D4AF37] transition-colors">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Halaman Utama Publik
            </a>
        </div>
    </div>

</body>
</html>
