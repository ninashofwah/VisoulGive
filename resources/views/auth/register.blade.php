@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto my-12 overflow-hidden bg-white rounded-[60px] border border-stone-100 shadow-[0_50px_100px_-20px_rgba(91,98,54,0.2)]">
    <div class="grid md:grid-cols-2">
        <div class="p-12 md:p-16 flex flex-col justify-center order-2 md:order-1">
            <div class="mb-8">
                <h3 class="text-4xl font-black text-stone-900 uppercase italic tracking-tighter leading-none mb-2">Join <span class="text-[#5b6236]">Us.</span></h3>
                <p class="text-stone-400 font-bold text-xs uppercase tracking-widest italic">Mari menjadi bagian dari perubahan</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf
                <div class="space-y-1">
                    <label class="ml-5 text-[10px] font-black uppercase tracking-widest text-stone-400">Full Name</label>
                    <input type="text" name="name" required class="w-full px-8 py-4 bg-stone-50 border border-stone-100 rounded-[25px] outline-none font-bold text-stone-800 focus:ring-2 focus:ring-[#5b6236]/20 transition-all" placeholder="Nama Lengkap">
                </div>

                <div class="space-y-1">
                    <label class="ml-5 text-[10px] font-black uppercase tracking-widest text-stone-400">Email Address</label>
                    <input type="email" name="email" required class="w-full px-8 py-4 bg-stone-50 border border-stone-100 rounded-[25px] outline-none font-bold text-stone-800 focus:ring-2 focus:ring-[#5b6236]/20 transition-all" placeholder="email@contoh.com">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="ml-5 text-[10px] font-black uppercase tracking-widest text-stone-400">Password</label>
                        <input type="password" name="password" required class="w-full px-8 py-4 bg-stone-50 border border-stone-100 rounded-[25px] outline-none font-bold text-stone-800 focus:ring-2 focus:ring-[#5b6236]/20 transition-all" placeholder="••••">
                    </div>
                    <div class="space-y-1">
                        <label class="ml-5 text-[10px] font-black uppercase tracking-widest text-stone-400">Confirm</label>
                        <input type="password" name="password_confirmation" required class="w-full px-8 py-4 bg-stone-50 border border-stone-100 rounded-[25px] outline-none font-bold text-stone-800 focus:ring-2 focus:ring-[#5b6236]/20 transition-all" placeholder="••••">
                    </div>
                </div>

                <button type="submit" class="w-full py-6 bg-[#5b6236] hover:bg-stone-900 text-white rounded-[25px] font-black uppercase text-xs tracking-[0.3em] transition-all duration-500 shadow-xl shadow-[#5b6236]/20 mt-6">
                    Create Account
                </button>
            </form>

            <div class="mt-8 text-center">
                <p class="text-xs font-bold text-stone-400 italic">Sudah punya akun? <a href="{{ route('login') }}" class="text-[#5b6236] font-black uppercase hover:underline">Sign In</a></p>
            </div>
        </div>

        <div class="relative hidden md:block overflow-hidden bg-[#5b6236] order-1 md:order-2">
            <img src="https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&q=80" class="absolute inset-0 object-cover w-full h-full opacity-50 brightness-75 transition-transform duration-[3s] hover:scale-110">
            <div class="relative z-10 flex flex-col justify-center h-full p-16 text-white text-center">
                <div class="mx-auto w-12 h-1 bg-[#a4ad8a] mb-8"></div>
                <h2 class="text-3xl font-black uppercase italic tracking-tighter leading-tight mb-4 text-center">
                    "Satu langkah kecilmu,<br>
                    satu harapan besar<br>
                    bagi sesama."
                </h2>
                <div class="mt-4 inline-block px-4 py-2 bg-white/10 backdrop-blur rounded-xl border border-white/20">
                    <p class="text-[10px] font-black uppercase tracking-widest">Join the movement</p>
                </div>
            </div>
            <div class="absolute inset-0 bg-gradient-to-b from-transparent via-[#4a502c]/50 to-[#4a502c]"></div>
        </div>
    </div>
</div>
@endsection