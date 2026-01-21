@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-6">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row justify-between items-end gap-6 mb-12">
        <div>
            <span class="bg-[#5b6236]/10 text-[#5b6236] text-[10px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest mb-4 inline-block">
                TRACKING ID: #VG-{{ $donasi->id }}
            </span>
            <h1 class="text-6xl font-black text-stone-900 uppercase italic tracking-tighter leading-none">
                Donation <br><span class="text-[#5b6236]">Map.</span>
            </h1>
        </div>
        <div class="text-right">
            <p class="text-stone-400 font-bold uppercase text-[10px] tracking-widest mb-1 italic">Current Status</p>
            <h2 class="text-3xl font-black text-[#5b6236] uppercase italic leading-none tracking-tighter">
                {{ str_replace('_', ' ', strtoupper($donasi->status_pengiriman ?? 'PENDING')) }}
            </h2>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
        {{-- SISI KIRI: PETA --}}
        <div class="lg:col-span-7">
            <div class="relative w-full h-[600px] rounded-[60px] border-8 border-white shadow-2xl overflow-hidden bg-stone-100">
                <iframe width="100%" height="100%" frameborder="0" src="https://maps.google.com/maps?q=-6.2238,106.7865&hl=id&z=15&output=embed"></iframe>
                
                {{-- Detail Alamat --}}
                <div class="absolute bottom-8 left-8 right-8 bg-stone-900/90 backdrop-blur-md p-8 rounded-[40px] text-white flex justify-between items-center">
                    <div>
                        <p class="text-[8px] font-black uppercase text-stone-400 tracking-widest mb-1">Live Update</p>
                        <p class="text-sm font-bold italic text-[#a4ad8a]">{{ $donasi->tracking_status ?? 'Menunggu kurir menjemput barang...' }}</p>
                    </div>
                    <a href="https://www.google.com/maps/dir/{{ urlencode($donasi->alamat_penjemputan) }}" target="_blank" class="p-4 bg-white/10 rounded-2xl hover:bg-white/20 transition-all">📍</a>
                </div>
            </div>
        </div>

        {{-- SISI KANAN: TIMELINE STATUS --}}
        <div class="lg:col-span-5 space-y-8">
            <div class="bg-white p-10 rounded-[55px] border border-stone-100 shadow-sm">
                <h3 class="font-black text-stone-900 uppercase italic text-xl mb-10">Delivery Timeline</h3>
                
                <div class="space-y-12 relative">
                    {{-- Garis Tengah --}}
                    <div class="absolute left-[19px] top-2 bottom-2 w-0.5 bg-stone-100"></div>

                    {{-- Step 1: Pending --}}
                    <div class="relative flex gap-6">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center z-10 {{ $donasi->status_pengiriman ? 'bg-[#5b6236] text-white' : 'bg-stone-100 text-stone-400' }}">✓</div>
                        <div>
                            <p class="text-xs font-black uppercase italic {{ $donasi->status_pengiriman ? 'text-stone-900' : 'text-stone-300' }}">Donasi Diterima</p>
                            <p class="text-[10px] text-stone-400 font-bold uppercase tracking-tight">Sistem telah mencatat donasi anda.</p>
                        </div>
                    </div>

                    {{-- Step 2: Picked Up --}}
                    <div class="relative flex gap-6">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center z-10 {{ in_array($donasi->status_pengiriman, ['picked_up','in_warehouse','delivered']) ? 'bg-[#5b6236] text-white' : 'bg-stone-100 text-stone-400' }}">📦</div>
                        <div>
                            <p class="text-xs font-black uppercase italic {{ in_array($donasi->status_pengiriman, ['picked_up','in_warehouse','delivered']) ? 'text-stone-900' : 'text-stone-300' }}">Picked Up</p>
                            @if($donasi->foto_pickup)
                                <a href="{{ asset('storage/'.$donasi->foto_pickup) }}" target="_blank" class="text-[9px] text-[#5b6236] font-black uppercase underline">Lihat Bukti Foto</a>
                            @endif
                        </div>
                    </div>

                    {{-- Step 3: In Warehouse --}}
                    <div class="relative flex gap-6">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center z-10 {{ in_array($donasi->status_pengiriman, ['in_warehouse','delivered']) ? 'bg-[#5b6236] text-white' : 'bg-stone-100 text-stone-400' }}">🏢</div>
                        <div>
                            <p class="text-xs font-black uppercase italic {{ in_array($donasi->status_pengiriman, ['in_warehouse','delivered']) ? 'text-stone-900' : 'text-stone-300' }}">In Institution/Warehouse</p>
                            @if($donasi->foto_warehouse)
                                <a href="{{ asset('storage/'.$donasi->foto_warehouse) }}" target="_blank" class="text-[9px] text-[#5b6236] font-black uppercase underline">Lihat Bukti Foto</a>
                            @endif
                        </div>
                    </div>

                    {{-- Step 4: Delivered --}}
                    <div class="relative flex gap-6">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center z-10 {{ $donasi->status_pengiriman == 'delivered' ? 'bg-[#5b6236] text-white' : 'bg-stone-100 text-stone-400' }}">🏁</div>
                        <div>
                            <p class="text-xs font-black uppercase italic {{ $donasi->status_pengiriman == 'delivered' ? 'text-stone-900' : 'text-stone-300' }}">Arrived at Location</p>
                            @if($donasi->foto_delivered)
                                <a href="{{ asset('storage/'.$donasi->foto_delivered) }}" target="_blank" class="text-[9px] text-[#5b6236] font-black uppercase underline">Lihat Bukti Penerimaan</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection