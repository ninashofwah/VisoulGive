@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-4">
    <div class="mb-12 px-2">
        <h1 class="text-4xl font-black text-stone-900 uppercase italic tracking-tighter leading-none">Field <span class="text-[#5b6236]">Relawan</span></h1>
        <p class="text-stone-400 text-[10px] font-black mt-2 uppercase tracking-[0.3em]">Lembaga Mitra: <span class="text-stone-900">{{ Auth::user()->lembaga }}</span></p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
        
        {{-- SISI KIRI: FORM UPDATE KEBUTUHAN --}}
        <div class="lg:col-span-4">
            <div class="bg-white p-10 rounded-[50px] border border-stone-100 shadow-[0_20px_50px_-15px_rgba(0,0,0,0.05)] sticky top-24">
                <h2 class="text-2xl font-black text-stone-800 mb-8 italic uppercase tracking-tighter leading-none">Update <span class="text-[#5b6236]">Kebutuhan</span></h2>
                
                <form action="{{ route('relawan.kebutuhan.store') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-[10px] font-black uppercase text-stone-400 mb-2 ml-4">Lokasi Bencana</label>
                        <select name="campaign_id" required class="w-full px-6 py-4 bg-stone-50 border-none rounded-2xl focus:ring-2 focus:ring-[#5b6236]/20 outline-none transition font-bold text-stone-700 text-sm">
                            <option value="">-- Pilih Lokasi --</option>
                            @foreach($campaigns as $c)
                                <option value="{{ $c->id }}">{{ $c->nama_bencana }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black uppercase text-stone-400 mb-2 ml-4">Nama Logistik</label>
                        <input type="text" name="nama_item" placeholder="Contoh: Selimut, Obat" required class="w-full px-6 py-4 bg-stone-50 border-none rounded-2xl focus:ring-2 focus:ring-[#5b6236]/20 outline-none transition text-sm font-bold">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black uppercase text-stone-400 mb-2 ml-4">Target</label>
                            <input type="number" name="target" placeholder="100" required class="w-full px-6 py-4 bg-stone-50 border-none rounded-2xl focus:ring-2 focus:ring-[#5b6236]/20 outline-none transition text-sm font-bold">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase text-stone-400 mb-2 ml-4">Satuan</label>
                            <select name="jenis" class="w-full px-6 py-4 bg-stone-50 border-none rounded-2xl focus:ring-2 focus:ring-[#5b6236]/20 outline-none transition font-bold text-sm">
                                <option value="barang">Unit/Pcs</option>
                                <option value="dana">Rupiah</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-5 bg-stone-900 text-white font-black uppercase tracking-widest text-xs rounded-2xl hover:bg-[#5b6236] transition-all shadow-xl mt-4 active:scale-95">
                        Update Kebutuhan
                    </button>
                </form>

                {{-- HISTORY PENGAJUAN --}}
                <div class="mt-10 pt-10 border-t border-stone-50">
                    <h3 class="text-[10px] font-black uppercase text-stone-400 mb-6 tracking-widest">History Pengajuan</h3>
                    <div class="space-y-4">
                        @foreach($myKebutuhan as $k)
                        <div class="p-4 bg-stone-50 rounded-2xl">
                            <div class="flex justify-between items-start mb-1">
                                <p class="text-xs font-black text-stone-800 uppercase italic">{{ $k->nama_item }}</p>
                                @if($k->is_approved == 0)
                                    <span class="text-amber-500 font-bold uppercase text-[8px] animate-pulse">⌛ Pending</span>
                                @else
                                    <span class="text-emerald-500 font-bold uppercase text-[8px]">✓ Published</span>
                                @endif
                            </div>
                            <p class="text-[9px] font-bold text-stone-400 uppercase tracking-tight">{{ $k->campaign->nama_bencana }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- SISI KANAN: LOGISTIK MASUK --}}
        <div class="lg:col-span-8">
            <div class="mb-8 flex justify-between items-center px-4">
                <h2 class="text-2xl font-black text-stone-900 italic uppercase tracking-tighter leading-none">Logistik <span class="text-[#5b6236]">Masuk</span></h2>
                <div class="flex items-center gap-2 bg-[#5b6236]/10 px-4 py-2 rounded-full border border-[#5b6236]/10">
                    <span class="w-2 h-2 bg-[#5b6236] rounded-full animate-pulse"></span>
                    <span class="text-[9px] font-black text-[#5b6236] uppercase tracking-widest">Siap Antar ke Lokasi</span>
                </div>
            </div>

            <div class="space-y-6">
                {{-- Hanya tampilkan barang yang statusnya in_warehouse --}}
                @forelse($donations->where('status_pengiriman', 'in_warehouse') as $d)
                <div class="bg-white p-10 rounded-[50px] border border-stone-100 shadow-[0_15px_40px_-15px_rgba(0,0,0,0.05)] hover:shadow-[0_30px_60px_-15px_rgba(0,0,0,0.1)] transition-all group">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-8">
                        <div class="flex-1">
                            <p class="text-[9px] font-black text-amber-600 uppercase tracking-[0.3em] mb-2 italic">📦 Dikirim dari Gudang Lembaga</p>
                            <p class="text-[9px] font-black text-[#5b6236] uppercase tracking-[0.3em] mb-2 italic">
                                {{ $d->kebutuhan->campaign->nama_bencana }}
                            </p>
                            <h3 class="text-3xl font-black text-stone-900 uppercase italic leading-none mb-4 tracking-tighter">
                                {{ $d->jumlah }} {{ $d->nama_barang }}
                            </h3>
                            <div class="flex flex-wrap gap-6 mt-6">
                                <div class="flex items-center text-xs font-bold text-stone-500">
                                    <span class="w-8 h-8 rounded-xl bg-stone-100 flex items-center justify-center mr-3 text-sm">👤</span>
                                    {{ $d->user->name }}
                                </div>
                                <div class="flex items-center text-xs font-bold text-[#5b6236]">
                                    <span class="w-8 h-8 rounded-xl bg-[#5b6236]/10 flex items-center justify-center mr-3 text-sm">📍</span>
                                    {{ $d->kota }}
                                </div>
                            </div>
                        </div>

                        <div class="w-full md:w-auto">
                            <form action="{{ route('relawan.donasi.delivered', $d->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="file" name="foto" id="bukti-{{ $d->id }}" class="hidden" onchange="this.form.submit()" required>
                                <label for="bukti-{{ $d->id }}" class="flex items-center justify-center gap-3 bg-stone-900 text-white px-10 py-5 rounded-[22px] text-[10px] font-black uppercase tracking-[0.2em] cursor-pointer hover:bg-[#5b6236] transition-all w-full shadow-xl active:scale-95">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                        Konfirmasi Sampai di Lokasi
                                </label>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <div class="bg-stone-50 border border-dashed border-stone-200 rounded-[50px] py-24 text-center">
                    <p class="text-stone-300 font-black italic text-xs uppercase tracking-widest">Belum ada barang di gudang pusat yang siap diantar.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection