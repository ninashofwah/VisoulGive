@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto my-12 overflow-hidden bg-white rounded-[60px] border border-stone-100 shadow-[0_50px_100px_-20px_rgba(91,98,54,0.2)]">
    <div class="grid md:grid-cols-2">
        <div class="relative hidden md:block overflow-hidden bg-[#5b6236]">
            <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&q=80" class="absolute inset-0 object-cover w-full h-full opacity-50 brightness-75">
            <div class="relative z-10 flex flex-col justify-end h-full p-16 text-white">
                <div class="w-12 h-1 bg-[#a4ad8a] mb-6"></div>
                <h2 class="text-3xl font-black uppercase italic tracking-tighter leading-tight mb-4">
                    Satu langkah kecilmu,<br>
                    <span class="text-[#a4ad8a]">satu harapan besar</span><br>
                    bagi sesama.
                </h2>
                <p class="text-white/60 font-medium italic text-xs tracking-widest uppercase">VisoulGive Transparency System</p>
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#4a502c] to-transparent"></div>
        </div>

        <div class="p-12 md:p-20 flex flex-col justify-center">
            <div class="mb-10 text-center md:text-left">
                <h3 class="text-4xl font-black text-stone-900 uppercase italic tracking-tighter leading-none mb-2">Welcome <span class="text-[#5b6236]">Back.</span></h3>
                <p class="text-stone-400 font-bold text-xs uppercase tracking-widest italic">Masuk untuk mengelola bantuan Anda</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf
                <div class="space-y-2">
                    <label class="ml-5 text-[10px] font-black uppercase tracking-widest text-stone-400">Email Address</label>
                    <input type="email" name="email" required class="w-full px-8 py-5 bg-stone-50 border border-stone-100 rounded-[25px] outline-none font-bold text-stone-800 focus:ring-2 focus:ring-[#5b6236]/20 transition-all placeholder:text-stone-300" placeholder="your@email.com">
                </div>

                <div class="space-y-2">
                    <div class="flex justify-between px-5">
                        <label class="text-[10px] font-black uppercase tracking-widest text-stone-400">Password</label>
                    </div>
                    <input type="password" name="password" required class="w-full px-8 py-5 bg-stone-50 border border-stone-100 rounded-[25px] outline-none font-bold text-stone-800 focus:ring-2 focus:ring-[#5b6236]/20 transition-all placeholder:text-stone-300" placeholder="••••••••">
                </div>

                <button type="submit" class="w-full py-6 bg-stone-900 hover:bg-[#5b6236] text-white rounded-[25px] font-black uppercase text-xs tracking-[0.3em] transition-all duration-500 shadow-xl active:scale-95">
                    Sign In
                </button>
            </form>

            <div class="mt-10 text-center">
                <p class="text-xs font-bold text-stone-400 italic">Belum punya akun? <a href="{{ route('register') }}" class="text-[#5b6236] font-black uppercase hover:underline">Daftar Sekarang</a></p>
            </div>
        </div>
    </div>
</div>
@endsection