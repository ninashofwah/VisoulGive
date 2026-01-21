<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VisoulGive</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fdfdfb; }
    </style>
</head>
<body class="text-stone-800">
    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-stone-100">
        <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-2xl font-black tracking-tighter text-[#5b6236] uppercase italic">
                Visoul<span class="text-stone-300">Give</span>
            </a>
            
            <div class="flex items-center gap-8 text-sm font-bold">
                <div class="hidden md:flex gap-8 text-stone-500">
                    <a href="{{ route('home') }}" class="{{ Request::is('/') ? 'text-[#5b6236]' : '' }} hover:text-[#5b6236] transition">Beranda</a>
                    <a href="{{ route('about') }}" class="{{ Request::is('about') ? 'text-[#5b6236]' : '' }} hover:text-[#5b6236] transition">Tentang</a>
                    
                    <a href="{{ route('contact') }}" class="relative {{ Request::is('contact') ? 'text-[#5b6236]' : '' }} hover:text-[#5b6236] transition flex items-center gap-1">
                        Kontak
                        @auth
                            @php
                                // Menghitung pesan masuk dari Admin untuk User
                                $notifCount = \App\Models\Message::where('user_id', Auth::id())
                                                ->where('sender', 'admin')
                                                ->where('is_read', false)
                                                ->count();
                            @endphp
                            @if($notifCount > 0)
                                <span class="flex h-2 w-2 rounded-full bg-red-500"></span>
                            @endif
                        @endauth
                    </a>
                </div>

                <div class="flex items-center gap-6 border-l pl-8 border-stone-100">
                    @if(Auth::check())
                        <div class="text-right">
                            <p class="text-[10px] font-black uppercase text-stone-400">Selamat Datang</p>
                            @php
                                // Struktur match asli untuk dashboard 
                                $dashboardRoute = match(Auth::user()->role) {
                                    'admin' => 'admin.index',
                                    'relawan' => 'relawan.index',
                                    default => 'donatur.index',
                                };

                                // Notifikasi khusus Admin 
                                $adminNotif = 0;
                                if(Auth::user()->role === 'admin') {
                                    $adminNotif = \App\Models\Message::where('sender', 'user')->where('is_read', false)->count();
                                }
                            @endphp
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route($dashboardRoute) }}" class="text-xs font-bold text-[#5b6236] hover:text-stone-900 transition">{{ Auth::user()->name }}</a>
                                @if(Auth::user()->role === 'admin' && $adminNotif > 0)
                                    <span class="bg-red-600 text-white text-[8px] px-1.5 py-0.5 rounded font-black animate-bounce">
                                        {{ $adminNotif }} NEW
                                    </span>
                                @endif
                            </div>
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="bg-stone-50 p-2 rounded-full text-stone-400 hover:text-red-500 transition border border-stone-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-stone-500 hover:text-stone-900 transition">Masuk</a>
                        <a href="{{ route('register') }}" class="bg-[#5b6236] text-white px-6 py-2.5 rounded-full text-sm font-bold shadow-lg shadow-[#5b6236]/20 hover:bg-[#4a502c] transition">Daftar</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-10">
        @yield('content')
    </main>
</body>
</html>