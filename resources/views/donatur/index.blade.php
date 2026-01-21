@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-4">
    <div class="mb-12 flex flex-col md:flex-row justify-between items-start md:items-end px-2 gap-6">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <div class="h-1 w-10 bg-[#5b6236] rounded-full"></div>
                <span class="text-[#5b6236] font-black text-[10px] uppercase tracking-[0.3em]">Personal Account</span>
            </div>
            <h1 class="text-5xl font-black text-stone-900 uppercase italic tracking-tighter leading-none">Profil <br><span class="text-[#6b7442]">Donatur</span></h1>
            <p class="text-stone-400 text-sm font-medium mt-1 italic">Halo, {{ Auth::user()->name }}! "Satu langkah kecilmu, satu harapan besar bagi sesama."</p>
        </div>
        
        <div class="bg-stone-900 p-8 rounded-[40px] border-b-8 border-[#5b6236] shadow-xl">
            <p class="text-white font-black text-4xl italic leading-none">{{ $donations->count() }}</p>
            <p class="text-stone-400 text-[9px] font-black uppercase tracking-widest mt-2">Total Donasi Anda</p>
        </div>
    </div>

    {{-- ALERT SUKSES --}}
    @if(session('success'))
        <div class="mb-8 p-6 bg-[#5b6236] text-white rounded-[30px] font-bold italic text-sm shadow-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="relative bg-white border border-stone-100 rounded-[50px] overflow-hidden shadow-[0_30px_60px_-15px_rgba(0,0,0,0.1)]">
        <div class="p-8 border-b border-stone-100 bg-stone-50/50 text-2xl font-black text-stone-900 italic uppercase">
            Riwayat <span class="text-[#5b6236]">Donasi</span>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-stone-50 border-b border-stone-100 text-[10px] font-black uppercase text-stone-400 tracking-widest">
                        <th class="p-8">Bencana & Barang</th>
                        <th class="p-8">Jumlah Donasi</th>
                        <th class="p-8 text-center">Status Tracking</th>
                        <th class="p-8 text-center">Konfirmasi Pickup</th> {{-- Judul Kolom Baru --}}
                        <th class="p-8 text-center">Live Tracking</th>
                        <th class="p-8 text-center">Detail/Bukti</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-50">
                    @forelse($donations as $donasi)
                    <tr class="hover:bg-[#5b6236]/5 transition-colors">
                        <td class="p-8">
                            <p class="text-[10px] font-black text-[#5b6236] uppercase mb-1 tracking-tighter">{{ $donasi->kebutuhan->campaign->nama_bencana }}</p>
                            <p class="text-xl font-black text-stone-900 italic uppercase leading-none">{{ $donasi->nama_barang }}</p>
                        </td>

                        <td class="p-8 font-black text-stone-800 italic">
                            @if($donasi->tipe_donasi == 'dana')
                                <p class="text-lg leading-none">Rp {{ number_format($donasi->jumlah, 0, ',', '.') }}</p>
                                <span class="text-[9px] bg-amber-50 text-amber-600 px-2 py-0.5 rounded-md uppercase tracking-widest not-italic border border-amber-100">Dana Cash</span>
                            @else
                                <p class="text-lg leading-none">{{ $donasi->jumlah }} Unit</p>
                                <span class="text-[9px] bg-blue-100 text-blue-600 px-2 py-0.5 rounded-md uppercase tracking-widest not-italic">Logistik Barang</span>
                            @endif
                        </td>

                        <td class="p-8 text-center">
                            <div class="flex flex-col items-center gap-1">
                                @if($donasi->status_pengiriman == 'delivered')
                                    <span class="text-[10px] font-black text-[#5b6236] uppercase italic bg-[#5b6236]/10 px-3 py-1 rounded-full">Sampai Lokasi</span>
                                @elseif($donasi->status_pengiriman == 'in_warehouse')
                                    <span class="text-[10px] font-black text-blue-600 uppercase italic bg-blue-50 px-3 py-1 rounded-full">Di Gudang Pusat</span>
                                @elseif($donasi->status_pengiriman == 'picked_up')
                                    <span class="text-[10px] font-black text-amber-600 uppercase italic bg-amber-50 px-3 py-1 rounded-full">Dibawa Kurir</span>
                                @else
                                    <span class="text-[10px] font-black text-stone-400 uppercase italic bg-stone-50 px-3 py-1 rounded-full">Pending</span>
                                @endif
                            </div>
                        </td>

                        {{-- TAMBAHAN: KOLOM KONFIRMASI PICKUP (UPLOAD FOTO) --}}
                        <td class="p-8 text-center">
                            @if($donasi->tipe_donasi == 'barang' && (!$donasi->status_pengiriman || $donasi->status_pengiriman == 'pending'))
                                <form action="{{ route('donatur.donasi.pickup', $donasi->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <input type="file" name="foto" id="pickup-{{ $donasi->id }}" class="hidden" onchange="this.form.submit()" required>
                                    <label for="pickup-{{ $donasi->id }}" class="cursor-pointer bg-stone-900 text-white px-4 py-2 rounded-xl text-[9px] font-black uppercase tracking-widest hover:bg-[#5b6236] transition-all inline-block shadow-lg">
                                        📸 Konfirmasi Dijemput
                                    </label>
                                </form>
                            @elseif($donasi->foto_pickup)
                                <span class="text-[9px] font-black text-[#5b6236] uppercase italic">✓ Sudah Pickup</span>
                            @else
                                <span class="text-stone-200 text-[9px] font-black uppercase italic">—</span>
                            @endif
                        </td>

                        <td class="p-8 text-center">
                            @if($donasi->tipe_donasi == 'barang' && $donasi->status_pengiriman != 'delivered')
                                <a href="{{ route('donatur.donasi.track', $donasi->id) }}" class="inline-block bg-white border border-stone-200 text-stone-900 px-6 py-3 rounded-2xl text-[9px] font-black uppercase tracking-widest hover:bg-stone-50 transition-all shadow-sm active:scale-95">
                                    Lacak Live
                                </a>
                            @else
                                <span class="text-[10px] font-black text-stone-200 uppercase italic">Nonaktif</span>
                            @endif
                        </td>

                        <td class="p-8 text-center">
                            @if($donasi->tipe_donasi == 'barang')
                                @if($donasi->foto_delivered || $donasi->bukti_foto)
                                    <a href="{{ asset('storage/' . ($donasi->foto_delivered ?? $donasi->bukti_foto)) }}" target="_blank" 
                                       class="text-[10px] font-black text-[#5b6236] underline uppercase italic tracking-widest decoration-2 decoration-[#5b6236]/20 hover:text-stone-900 transition-colors">
                                        Lihat Foto Bukti
                                    </a>
                                @else
                                    <span class="text-stone-200 text-[10px] font-black uppercase italic">Belum Ada</span>
                                @endif
                            @else
                                @if($donasi->bukti_transfer)
                                    <a href="{{ asset('storage/' . $donasi->bukti_transfer) }}" target="_blank" 
                                       class="text-[10px] font-black text-stone-400 underline uppercase italic tracking-widest decoration-2 decoration-stone-200 hover:text-stone-900 transition-colors">
                                        Bukti Transfer
                                    </a>
                                @else
                                    <span class="text-stone-200 text-[10px] font-black uppercase italic">Belum Ada</span>
                                @endif
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-24 text-center text-stone-200 font-black italic uppercase tracking-[0.3em]">Belum ada riwayat donasi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection