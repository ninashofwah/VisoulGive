<div class="flex items-center gap-10">
    <div class="hidden md:flex gap-8 text-sm font-bold text-stone-600">
        <a href="/">Beranda</a>
        <a href="/about">Tentang</a>
    </div>

    @auth
        <div class="flex items-center gap-6 border-l pl-8 border-stone-200">
            <div class="text-right">
                <p class="text-[10px] font-black text-stone-400 uppercase tracking-widest mb-1">Masuk Sebagai</p>
                @if(Auth::user()->role == 'admin')
                    <a href="{{ route('admin.index') }}" class="text-sm font-bold text-red-600 uppercase">Panel Admin</a>
                @elseif(Auth::user()->role == 'relawan')
                    <a href="{{ route('relawan.index') }}" class="text-sm font-bold text-emerald-700 uppercase">Panel Relawan</a>
                @else
                    <a href="{{ route('donatur.index') }}" class="text-sm font-bold text-stone-800 uppercase">Dashboard Saya</a>
                @endif
            </div>
            
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="bg-stone-100 p-2.5 rounded-full text-stone-400 hover:text-red-500 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </button>
            </form>
        </div>
    @else
        <div class="flex items-center gap-4">
            <a href="/login" class="text-sm font-bold text-stone-600">Masuk</a>
            <a href="/register" class="bg-emerald-700 text-white px-6 py-2.5 rounded-full text-sm font-bold hover:bg-stone-800 transition shadow-md shadow-emerald-100">Gabung Sekarang</a>
        </div>
    @endauth
</div>