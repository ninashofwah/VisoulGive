@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-10 px-6">
    {{-- NAVIGASI BALIK KE DASHBOARD --}}
    <div class="mb-8">
        <a href="{{ route('admin.index') }}" class="text-[10px] font-black uppercase tracking-[0.2em] text-stone-400 hover:text-[#5b6236] transition-colors flex items-center gap-2 group">
            <span class="text-lg group-hover:-translate-x-1 transition-transform">←</span> Kembali ke Dashboard
        </a>
    </div>

    {{-- HEADER --}}
    <div class="mb-12">
        <h1 class="text-6xl font-black text-stone-900 uppercase italic tracking-tighter leading-none">
            Inbound <span class="text-[#5b6236]">Messages.</span>
        </h1>
        <p class="text-stone-400 font-bold italic mt-4 text-xs uppercase tracking-[0.2em]">"Satu langkah kecilmu, satu harapan besar bagi sesama."</p>
    </div>

    <div class="grid grid-cols-1 gap-8">
        @forelse($users as $user)
            @php
                $unread = $user->messages()->where('sender', 'user')->where('is_read', false)->count();
                $lastMsg = $user->messages->last();
            @endphp
            <a href="{{ route('admin.chat.show', $user->id) }}" class="group relative block">
                {{-- Decorative Shadow --}}
                <div class="absolute inset-0 bg-[#5b6236]/10 rounded-[40px] translate-x-3 translate-y-3 transition-transform group-hover:translate-x-0 group-hover:translate-y-0"></div>
                
                <div class="relative bg-white border border-stone-100 p-10 rounded-[40px] flex justify-between items-center shadow-sm hover:shadow-2xl transition-all duration-500">
                    <div class="flex items-center gap-8">
                        <div class="w-20 h-20 bg-stone-900 rounded-[25px] flex items-center justify-center text-white font-black text-2xl shadow-xl group-hover:bg-[#5b6236] transition-all duration-500 group-hover:rotate-6">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <div>
                            <h3 class="font-black text-stone-900 uppercase italic text-xl tracking-tighter">{{ $user->name }}</h3>
                            <div class="flex items-center gap-2 mt-2">
                                <span class="w-2 h-2 rounded-full bg-stone-200"></span>
                                <p class="text-xs font-bold text-stone-400 italic line-clamp-1 uppercase tracking-tight">
                                    {{ $lastMsg ? $lastMsg->message : 'Belum ada percakapan baru' }}
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex flex-col items-end gap-4">
                        @if($unread > 0)
                            <div class="bg-red-500 text-white text-[9px] px-4 py-1.5 rounded-full font-black animate-bounce shadow-lg shadow-red-500/20 uppercase tracking-widest">
                                {{ $unread }} PESAN BARU
                            </div>
                        @else
                            <div class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-[#5b6236]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-[9px] font-black uppercase text-stone-300 tracking-[0.2em] italic">Terbaca</span>
                            </div>
                        @endif
                        <p class="text-[9px] font-black uppercase text-stone-400 tracking-[0.3em] italic bg-stone-50 px-3 py-1 rounded-lg">
                            {{ $lastMsg ? $lastMsg->created_at->diffForHumans() : '' }}
                        </p>
                    </div>
                </div>
            </a>
        @empty
            <div class="py-20 text-center bg-stone-50 rounded-[50px] border-2 border-dashed border-stone-200">
                <p class="text-stone-400 font-black uppercase italic tracking-widest text-sm">Belum ada pesan masuk</p>
            </div>
        @endforelse
    </div>
</div>
@endsection