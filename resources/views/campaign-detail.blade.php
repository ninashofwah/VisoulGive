@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-6">
    {{-- Tombol Kembali --}}
    <a href="/" class="text-stone-400 hover:text-[#5b6236] font-black text-[10px] uppercase tracking-[0.3em] mb-10 inline-block italic transition-all">
        ← Kembali ke Penjelajahan
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
        
        {{-- SISI KIRI: GAMBAR & DETAIL LOKASI --}}
        <div class="lg:col-span-7 space-y-10">
            {{-- Image Section --}}
            <div class="rounded-[60px] overflow-hidden shadow-[0_40px_80px_-15px_rgba(91,98,54,0.3)] border-8 border-white group relative">
                <img src="{{ asset('storage/' . $campaign->gambar) }}" class="w-full h-[500px] object-cover transition-transform duration-[2s] group-hover:scale-105">
                <div class="absolute top-8 left-8">
                    <span class="backdrop-blur-md bg-stone-900/80 text-white px-6 py-2 rounded-full font-black text-[9px] uppercase tracking-[0.3em]">
                        🚩 Kondisi: {{ strtoupper($campaign->tingkat_genting) }}
                    </span>
                </div>
            </div>

            {{-- Deskripsi --}}
            <div class="px-2">
                <h1 class="text-6xl font-black text-stone-900 uppercase italic tracking-tighter mb-6 leading-tight">{{ $campaign->nama_bencana }}</h1>
                <p class="text-stone-500 text-xl italic leading-relaxed mb-10">"{{ $campaign->deskripsi }}"</p>
            </div>

            {{-- BOX LOKASI --}}
            <div class="bg-stone-900 p-12 rounded-[60px] text-white shadow-2xl relative overflow-hidden">
                <div class="flex flex-col gap-6">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-[#5b6236] rounded-2xl flex items-center justify-center text-2xl shadow-lg shadow-[#5b6236]/30">📍</div>
                        <h3 class="font-black uppercase italic tracking-widest text-lg leading-none">Lokasi Kejadian</h3>
                    </div>
                    
                    <div class="bg-white/5 p-10 rounded-[40px] border border-white/10">
                        <p class="text-xl font-bold italic leading-relaxed text-stone-200">
                            {{ $campaign->lokasi }}
                        </p>
                        <div class="mt-8 pt-8 border-t border-white/5 flex items-center justify-between">
                            <p class="text-[9px] font-black text-[#a4ad8a] uppercase tracking-[0.3em] italic">
                                Area Terverifikasi Sistem VisoulGive
                            </p>
                            <a href="https://www.google.com/maps/search/{{ urlencode($campaign->lokasi) }}" target="_blank" class="text-[10px] font-black uppercase text-[#5b6236] hover:text-white transition-colors tracking-widest">
                                Lihat di Google Maps →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SISI KANAN: KEBUTUHAN LOGISTIK --}}
        <div class="lg:col-span-5">
            <div class="bg-white p-12 rounded-[60px] border border-stone-100 shadow-sm sticky top-24">
                <h2 class="text-3xl font-black text-stone-900 mb-10 uppercase italic tracking-tighter leading-none">
                    Kebutuhan <span class="text-[#5b6236]">Logistik.</span>
                </h2>
                
                <div class="space-y-12">
                    @forelse($kebutuhan as $k)
                        @php
                            $persen = $k->target > 0 ? ($k->terkumpul / $k->target) * 100 : 0;
                            $sisa = $k->target - $k->terkumpul;
                        @endphp
                        <div class="group">
                            <div class="flex justify-between items-end mb-4">
                                <div>
                                    <p class="text-lg font-black text-stone-900 uppercase italic group-hover:text-[#5b6236] transition-colors leading-none">{{ $k->nama_item }}</p>
                                    <p class="text-[10px] text-stone-400 font-bold uppercase tracking-widest mt-1">
                                        {{ $sisa > 0 ? 'Kurang ' . number_format($sisa) . ' unit' : 'Bantuan Terpenuhi ✓' }}
                                    </p>
                                </div>
                                <span class="text-sm font-black text-[#5b6236] italic">{{ round($persen) }}%</span>
                            </div>
                            
                            <div class="w-full h-3 bg-stone-50 rounded-full overflow-hidden mb-6 border border-stone-100 shadow-inner">
                                <div class="h-full bg-[#5b6236] rounded-full transition-all duration-1000" style="width: {{ $persen }}%"></div>
                            </div>

                            @if($sisa > 0)
                                <a href="{{ route('donatur.donasi.create', $k->id) }}" 
                                   class="block w-full text-center py-4 bg-stone-900 text-white text-[10px] font-black uppercase tracking-[0.2em] rounded-2xl hover:bg-[#5b6236] transition-all shadow-xl active:scale-95">
                                    Donasi Sekarang
                                </a>
                            @endif
                        </div>
                    @empty
                        {{-- Tampilan saat tidak ada data yang is_approved = 1 --}}
                        <div class="py-20 text-center">
                            <div class="w-16 h-16 bg-stone-50 rounded-full flex items-center justify-center mx-auto mb-6">
                                <span class="text-2xl">⏳</span>
                            </div>
                            <p class="text-stone-400 italic text-[10px] uppercase font-black tracking-[0.2em] leading-relaxed px-10">
                                Daftar kebutuhan sedang diverifikasi oleh admin atau sudah terpenuhi semua.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection