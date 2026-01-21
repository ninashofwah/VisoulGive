@extends('layouts.app')

@section('content')
<div class="space-y-24 py-6">
    
    {{-- HERO SECTION --}}
    <div class="relative group">
        <div class="absolute -inset-4 bg-[#5b6236]/5 rounded-[60px] blur-3xl"></div>
        <div class="relative h-[600px] w-full rounded-[55px] overflow-hidden shadow-[0_30px_60px_-15px_rgba(0,0,0,0.3)]">
            <img src="{{ asset('images/header.jpg') }}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-[2s] group-hover:scale-105">
            <div class="absolute inset-0 bg-gradient-to-tr from-[#1c1d11]/90 via-[#4a502c]/40 to-transparent"></div>
            <div class="relative z-10 flex flex-col items-center justify-center h-full text-center px-6">
                <h1 class="text-7xl md:text-8xl font-black text-white uppercase italic tracking-tighter leading-none mb-6">Visoul<span class="text-[#a4ad8a]">Give.</span></h1>
                <p class="text-white/70 text-lg md:text-xl font-medium italic max-w-2xl mb-12 leading-relaxed">Menjembatani niat baik melalui sistem distribusi logistik yang transparan dan terukur.</p>
                <div class="flex flex-wrap justify-center gap-6">
                    <a href="{{ route('register') }}" class="px-10 py-5 bg-[#5b6236] text-white rounded-2xl font-black uppercase text-xs tracking-[0.2em] transition-all shadow-lg active:scale-95">Mulai Berdonasi</a>
                    <a href="#campaign" class="px-10 py-5 bg-white/10 backdrop-blur-md border border-white/20 text-white rounded-2xl font-black uppercase text-xs tracking-[0.2em] hover:bg-white/20 transition-all">Lihat Bencana</a>
                </div>
            </div>
        </div>
    </div>

    {{-- JUDUL SECTION --}}
    <div id="campaign" class="flex flex-col items-center text-center space-y-4 pt-10">
        <div class="w-12 h-1.5 bg-[#5b6236] rounded-full"></div>
        <h2 class="text-4xl font-black text-stone-900 uppercase italic tracking-tighter">Bencana <span class="text-[#6b7442]">Terkini</span></h2>
        <p class="text-stone-400 text-sm font-bold uppercase tracking-widest italic">Tanggap Darurat & Penyaluran Logistik</p>
    </div>

    {{-- GRID CAMPAIGN --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-20">
        @foreach($campaigns as $c)
        <div class="group flex flex-col bg-white rounded-[45px] border border-stone-100 shadow-[0_10px_40px_-15px_rgba(0,0,0,0.05)] hover:shadow-[0_40px_80px_-20px_rgba(0,0,0,0.15)] hover:-translate-y-4 transition-all duration-700">
            
            <div class="relative h-64 m-3 overflow-hidden rounded-[38px] border border-stone-100 shadow-inner">
                <img src="{{ asset('storage/' . $c->gambar) }}" class="w-full h-full object-cover transition-transform duration-[1.5s] group-hover:scale-110">
                <div class="absolute top-5 left-5">
                    <div class="px-4 py-2 bg-white/90 backdrop-blur-md border border-stone-100 rounded-2xl shadow-xl">
                        <p class="text-[9px] font-black uppercase tracking-widest text-[#4a502c]">📍 {{ $c->lokasi }}</p>
                    </div>
                </div>
            </div>

            <div class="p-10 pt-6 flex flex-col flex-1">
                <div class="flex justify-between items-start mb-4">
                    <span class="text-[9px] font-black px-3 py-1 bg-[#5b6236]/10 text-[#5b6236] rounded-lg uppercase tracking-widest italic">
                        {{ strtoupper($c->tingkat_genting) }}
                    </span>
                </div>

                <h3 class="text-2xl font-black text-stone-900 mb-6 uppercase italic leading-tight tracking-tight h-14 overflow-hidden">
                    {{ $c->nama_bencana }}
                </h3>
                
                {{-- BAGIAN PERSENTASE BARANG --}}
                <div class="mt-auto space-y-6">
                    <div class="space-y-4 max-h-48 overflow-y-auto pr-2 custom-scrollbar">
                        {{-- PERBAIKAN: Menambahkan where('is_approved', 1) agar hanya yang di-ACC muncul --}}
                        @forelse($c->kebutuhans->where('is_approved', 1) as $k)
                            @php
                                $persenItem = $k->target > 0 ? round(($k->terkumpul / $k->target) * 100) : 0;
                            @endphp
                            <div class="space-y-2">
                                <div class="flex justify-between items-end">
                                    <p class="text-[9px] font-black uppercase tracking-widest text-stone-400 italic">{{ $k->nama_item }}</p>
                                    <span class="text-[10px] font-black text-[#5b6236]">{{ $persenItem }}%</span>
                                </div>
                                <div class="relative w-full h-1.5 bg-stone-100 rounded-full overflow-hidden">
                                    <div class="absolute inset-y-0 left-0 bg-[#5b6236] rounded-full transition-all duration-[1.5s]" style="width: {{ min($persenItem, 100) }}%"></div>
                                </div>
                            </div>
                        @empty
                            <div class="py-6 text-center">
                                <p class="text-[9px] text-stone-300 italic uppercase font-black tracking-widest">Daftar kebutuhan sedang disusun admin...</p>
                            </div>
                        @endforelse
                    </div>

                    <a href="{{ route('campaign.show', $c->id) }}" class="relative inline-flex items-center justify-center w-full py-5 bg-stone-900 hover:bg-[#4a502c] text-white rounded-2xl overflow-hidden transition-all duration-500 mt-4">
                        <span class="relative z-10 font-black uppercase text-[10px] tracking-[0.3em]">Bantu Sekarang</span>
                        <div class="absolute inset-0 translate-y-full group-hover:translate-y-0 bg-[#5b6236] transition-transform duration-500"></div>
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 3px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #5b6236; border-radius: 10px; }
</style>
@endsection