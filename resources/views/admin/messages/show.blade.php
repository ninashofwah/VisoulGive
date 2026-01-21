@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-10 px-6">

    <div class="bg-white border border-stone-100 rounded-[55px] shadow-[0_40px_80px_-20px_rgba(0,0,0,0.15)] flex flex-col h-[700px] overflow-hidden">
        
        {{-- HEADER CHAT --}}
        <div class="p-8 bg-stone-900 text-white flex items-center justify-between border-b-4 border-[#5b6236]">
            <div class="flex items-center gap-5">
                {{-- Tombol Ikon Back tetap ke List Pesan --}}
                <a href="{{ route('admin.chat.index') }}" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-white/20 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <div class="w-12 h-12 bg-[#a4ad8a] rounded-2xl flex items-center justify-center text-stone-900 font-black text-xl shadow-lg">
                    {{ substr($user->name, 0, 1) }}
                </div>
                <div>
                    <h3 class="font-black uppercase italic tracking-widest text-sm leading-none">{{ $user->name }}</h3>
                    <p class="text-[9px] text-[#a4ad8a] font-bold uppercase mt-1">Donatur Member</p>
                </div>
            </div>
            <div class="text-right hidden md:block">
                <p class="text-[8px] font-black uppercase tracking-[0.3em] text-stone-500 italic">Official Support Line</p>
            </div>
        </div>

        {{-- BUBBLE CHAT --}}
        <div class="flex-1 overflow-y-auto p-10 bg-stone-50 space-y-6 flex flex-col" id="adminChatContainer">
            @foreach($messages as $msg)
                <div class="flex {{ $msg->sender == 'admin' ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-[75%] p-5 rounded-[30px] {{ $msg->sender == 'admin' ? 'bg-[#5b6236] text-white shadow-xl shadow-[#5b6236]/20' : 'bg-white border border-stone-100 text-stone-800' }}">
                        <p class="text-xs font-bold leading-relaxed">{{ $msg->message }}</p>
                        <span class="text-[8px] uppercase font-black mt-2 block opacity-50">{{ $msg->created_at->format('H:i') }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- INPUT FIELD --}}
        <form action="{{ route('admin.chat.send', $user->id) }}" method="POST" class="p-8 bg-white border-t border-stone-100 flex gap-4">
            @csrf
            <input type="text" name="message" required placeholder="Tulis balasan resmi Anda..." 
                   class="flex-1 px-8 py-5 bg-stone-50 rounded-2xl outline-none font-bold text-sm border-none focus:ring-2 focus:ring-[#5b6236]/20 transition-all">
            
            <button class="bg-stone-900 hover:bg-[#5b6236] text-white px-10 rounded-2xl font-black uppercase text-xs tracking-widest transition-all active:scale-95 shadow-lg">
                Balas
            </button>
        </form>
    </div>
    
    <p class="text-center mt-8 text-[#5b6236] text-[10px] font-black uppercase tracking-widest italic">
        "Satu langkah kecilmu, satu harapan besar bagi sesama."
    </p>
</div>

<script>
    const container = document.getElementById('adminChatContainer');
    if(container) {
        container.scrollTop = container.scrollHeight;
    }
</script>
@endsection