@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-12 px-6">
    
    {{-- HEADER & TOMBOL NAVIGASI --}}
    <div class="flex flex-col md:flex-row justify-between items-end gap-6 mb-12">
        <div>
            <span class="bg-[#5b6236]/10 text-[#5b6236] text-[10px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest mb-4 inline-block">
                Administrator Panel
            </span>
            <h1 class="text-6xl font-black text-stone-900 uppercase italic tracking-tighter leading-none">
                Admin <br><span class="text-[#5b6236]">Dashboard.</span>
            </h1>
        </div>
        <div class="flex gap-4">
            <a href="{{ route('admin.chat.index') }}" class="bg-white border border-stone-200 text-stone-900 px-8 py-4 rounded-[25px] font-black uppercase italic text-xs tracking-widest hover:bg-stone-50 transition-all shadow-sm">
                Messages
            </a>
            <a href="{{ route('admin.campaign.create') }}" class="bg-stone-900 text-white px-8 py-4 rounded-[25px] font-black uppercase italic text-xs tracking-widest hover:bg-[#5b6236] transition-all shadow-xl">
                + Create Campaign
            </a>
        </div>
    </div>

    {{-- ALERT SUKSES --}}
    @if(session('success'))
        <div class="mb-8 p-6 bg-[#5b6236] text-white rounded-[30px] font-bold italic text-sm shadow-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- SECTION 1: ANTREAN VERIFIKASI KEBUTUHAN (DARI RELAWAN) --}}
    <div class="mb-16">
        <div class="flex items-center gap-4 mb-8">
            <h2 class="text-2xl font-black text-stone-900 uppercase italic tracking-tighter">Verification <span class="text-[#5b6236]">Queue.</span></h2>
            <div class="h-[2px] flex-1 bg-stone-100"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($pendingKebutuhan as $pk)
            <div class="bg-white p-8 rounded-[45px] border border-stone-100 shadow-xl hover:shadow-2xl transition-all relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-24 h-24 bg-[#5b6236]/5 rounded-bl-[80px] -mr-8 -mt-8"></div>
                
                <div class="relative">
                    <span class="text-[9px] font-black text-[#5b6236] uppercase tracking-widest mb-2 block italic">New Request from {{ $pk->user->name }}</span>
                    <h3 class="text-2xl font-black text-stone-900 uppercase italic leading-none mb-4 tracking-tighter">{{ $pk->nama_item }}</h3>
                    
                    <div class="space-y-3 mb-8">
                        <div class="flex justify-between text-[10px] font-bold uppercase italic">
                            <span class="text-stone-400">Campaign:</span>
                            <span class="text-stone-900">{{ $pk->campaign->nama_bencana }}</span>
                        </div>
                        <div class="flex justify-between text-[10px] font-bold uppercase italic">
                            <span class="text-stone-400">Target:</span>
                            <span class="text-stone-900">{{ $pk->target }} {{ $pk->jenis }}</span>
                        </div>
                    </div>

                    <form action="{{ route('admin.kebutuhan.approve', $pk->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-4 bg-stone-900 text-white rounded-2xl font-black uppercase italic text-[10px] tracking-widest hover:bg-[#5b6236] transition-all shadow-lg active:scale-95">
                            Approve & Publish
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="col-span-full py-12 bg-stone-50 rounded-[40px] border border-dashed border-stone-200 text-center">
                <p class="text-stone-400 font-black italic text-xs uppercase tracking-widest">No pending logistics requests.</p>
            </div>
            @endforelse
        </div>
    </div>

    {{-- BARU: SECTION 2: LOGISTIK MASUK GUDANG (IN WAREHOUSE) --}}
    <div class="mb-16">
        <div class="flex items-center gap-4 mb-8">
            <h2 class="text-2xl font-black text-stone-900 uppercase italic tracking-tighter">Warehouse <span class="text-[#5b6236]">Arrival.</span></h2>
            <div class="h-[2px] flex-1 bg-stone-100"></div>
        </div>

        <div class="bg-white rounded-[50px] border border-stone-100 shadow-2xl overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-stone-50/50">
                        <th class="py-6 px-10 text-[10px] font-black uppercase tracking-[0.3em] text-stone-400">Item & Amount</th>
                        <th class="py-6 px-10 text-[10px] font-black uppercase tracking-[0.3em] text-stone-400">Pickup Evidence</th>
                        <th class="py-6 px-10 text-[10px] font-black uppercase tracking-[0.3em] text-stone-400 text-right">Confirmation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-50">
                    @forelse($donations->where('status_pengiriman', 'picked_up') as $d)
                    <tr class="group hover:bg-stone-50/30 transition-all">
                        <td class="py-8 px-10">
                            <p class="font-black text-stone-900 uppercase italic text-lg leading-none group-hover:text-[#5b6236] transition-colors">
                                {{ $d->jumlah }} {{ $d->nama_barang }}
                            </p>
                            <p class="text-[9px] font-bold text-stone-400 uppercase mt-2 tracking-widest italic">Donatur: {{ $d->user->name }}</p>
                        </td>
                        <td class="py-8 px-10">
                            @if($d->foto_pickup)
                            <a href="{{ asset('storage/' . $d->foto_pickup) }}" target="_blank" class="text-[9px] font-black text-[#5b6236] underline uppercase tracking-widest italic">
                                [ View Pickup Photo ]
                            </a>
                            @endif
                        </td>
                        <td class="py-8 px-10 text-right">
                            <form action="{{ route('admin.donasi.warehouse', $d->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="file" name="foto" id="wh-{{ $d->id }}" class="hidden" onchange="this.form.submit()" required>
                                <label for="wh-{{ $d->id }}" class="inline-block bg-[#5b6236] text-white px-8 py-4 rounded-[20px] font-black uppercase italic text-[10px] tracking-widest cursor-pointer hover:bg-stone-900 transition-all shadow-lg active:scale-95">
                                    🏢 In Warehouse
                                </label>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="py-12 text-center text-stone-300 font-black italic text-xs uppercase tracking-widest">No items currently in transit to warehouse.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- SECTION 3: DAFTAR CAMPAIGN --}}
    <div class="space-y-8">
        <div class="flex items-center gap-4">
            <h2 class="text-2xl font-black text-stone-900 uppercase italic tracking-tighter">Active <span class="text-[#5b6236]">Campaigns.</span></h2>
            <div class="h-[2px] flex-1 bg-stone-100"></div>
        </div>

        <div class="bg-white rounded-[50px] border border-stone-100 shadow-2xl overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-stone-50/50">
                        <th class="py-6 px-10 text-[10px] font-black uppercase tracking-[0.3em] text-stone-400">Campaign Name</th>
                        <th class="py-6 px-10 text-[10px] font-black uppercase tracking-[0.3em] text-stone-400">Location</th>
                        <th class="py-6 px-10 text-[10px] font-black uppercase tracking-[0.3em] text-stone-400 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-50">
                    @foreach($campaigns as $cp)
                    <tr class="group hover:bg-stone-50/30 transition-all">
                        <td class="py-8 px-10">
                            <p class="font-black text-stone-900 uppercase italic text-lg leading-none group-hover:text-[#5b6236] transition-colors">
                                {{ $cp->nama_bencana }}
                            </p>
                        </td>
                        <td class="py-8 px-10">
                            <p class="text-xs font-bold text-stone-400 uppercase italic tracking-tight">
                                📍 {{ $cp->lokasi }}
                            </p>
                        </td>
                        <td class="py-8 px-10 text-right">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('admin.campaign.edit', $cp->id) }}" class="p-4 bg-stone-100 text-stone-900 rounded-2xl hover:bg-stone-900 hover:text-white transition-all text-[10px] font-black uppercase italic">
                                    Edit
                                </a>
                                <form action="{{ route('admin.campaign.delete', $cp->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus campaign ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-4 bg-red-50 text-red-500 rounded-2xl hover:bg-red-500 hover:text-white transition-all text-[10px] font-black uppercase italic">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- FOOTER INFO --}}
    <div class="mt-12 p-8 bg-stone-900 rounded-[45px] text-center">
        <p class="text-stone-500 text-[10px] font-black uppercase tracking-[0.4em] italic">
            VisoulGive Control System &copy; 2026
        </p>
    </div>
</div>
@endsection