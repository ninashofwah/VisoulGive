@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<div class="max-w-7xl mx-auto py-12 px-6">
    <a href="{{ route('admin.index') }}" class="text-[10px] font-black uppercase tracking-widest text-stone-400 hover:text-stone-900 transition-all mb-4 inline-block">
        ← Kembali ke Dashboard
    </a>
    <h1 class="text-6xl font-black text-stone-900 uppercase italic tracking-tighter mb-12">
        Create <br><span class="text-[#5b6236]">Campaign.</span>
    </h1>

    <form action="{{ route('admin.campaign.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            
            {{-- SISI KIRI: INFO BENCANA --}}
            <div class="lg:col-span-4 space-y-6">
                <div class="bg-white p-8 rounded-[40px] shadow-sm border border-stone-100 space-y-6">
                    <div>
                        <label class="text-[9px] font-black uppercase tracking-widest text-stone-400 block mb-2 px-4">Nama Bencana</label>
                        <input type="text" name="nama_bencana" placeholder="Contoh: Banjir Jakarta Selatan" class="w-full bg-stone-50 border-none rounded-2xl p-4 font-bold text-sm focus:ring-2 focus:ring-[#5b6236]" required>
                    </div>
                    <div>
                        <label class="text-[9px] font-black uppercase tracking-widest text-stone-400 block mb-2 px-4">Foto Kejadian</label>
                        <input type="file" name="gambar" class="w-full bg-stone-50 border-none rounded-2xl p-4 text-xs font-bold" required>
                    </div>
                    <div>
                        <label class="text-[9px] font-black uppercase tracking-widest text-stone-400 block mb-2 px-4">Deskripsi</label>
                        <textarea name="deskripsi" rows="4" placeholder="Kondisi terkini..." class="w-full bg-stone-50 border-none rounded-2xl p-4 text-sm font-bold italic focus:ring-2 focus:ring-[#5b6236]" required></textarea>
                    </div>
                    <div class="bg-stone-900 p-6 rounded-[30px]">
                        <label class="text-[9px] font-black uppercase tracking-widest text-stone-400 block mb-2">Tingkat Urgensi</label>
                        <select name="tingkat_genting" class="w-full bg-stone-800 text-white border-none rounded-xl p-3 text-xs font-black uppercase tracking-widest">
                            <option value="rendah">Rendah</option>
                            <option value="sedang" selected>Sedang</option>
                            <option value="darurat">Darurat</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- SISI KANAN: LOKASI DETAIL JABODETABEK --}}
            <div class="lg:col-span-8">
                <div class="bg-stone-50 p-10 rounded-[60px] border border-stone-100 space-y-8 shadow-inner">
                    <h3 class="text-[10px] font-black uppercase tracking-widest text-[#5b6236] italic">📍 Lokasi Spesifik Jabodetabek</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <input type="text" id="jalan" name="lokasi" placeholder="Nama Jalan / Patokan Lokasi" class="w-full border-none rounded-2xl p-4 shadow-sm font-bold text-sm focus:ring-2 focus:ring-[#5b6236]" required>
                        </div>
                        <input type="text" placeholder="RT / RW" class="border-none rounded-2xl p-4 shadow-sm font-bold text-sm">
                        <input type="text" id="kelurahan" placeholder="Kelurahan" class="border-none rounded-2xl p-4 shadow-sm font-bold text-sm">
                        <input type="text" id="kecamatan" placeholder="Kecamatan" class="border-none rounded-2xl p-4 shadow-sm font-bold text-sm">
                        
                        {{-- Dropdown Kota/Kabupaten Detail Jabodetabek --}}
                        <select id="kota" class="border-none rounded-2xl p-4 shadow-sm font-bold text-sm focus:ring-2 focus:ring-[#5b6236]">
                            <option value="">Pilih Kota/Kabupaten</option>
                            <optgroup label="DKI Jakarta">
                                <option value="Jakarta Pusat">Jakarta Pusat</option>
                                <option value="Jakarta Selatan">Jakarta Selatan</option>
                                <option value="Jakarta Timur">Jakarta Timur</option>
                                <option value="Jakarta Barat">Jakarta Barat</option>
                                <option value="Jakarta Utara">Jakarta Utara</option>
                            </optgroup>
                            <optgroup label="Banten">
                                <option value="Tangerang Selatan">Kota Tangerang Selatan (Tangsel)</option>
                                <option value="Kota Tangerang">Kota Tangerang</option>
                                <option value="Kabupaten Tangerang">Kabupaten Tangerang</option>
                            </optgroup>
                            <optgroup label="Jawa Barat">
                                <option value="Kota Bogor">Kota Bogor</option>
                                <option value="Kabupaten Bogor">Kabupaten Bogor</option>
                                <option value="Kota Depok">Kota Depok</option>
                                <option value="Kota Bekasi">Kota Bekasi</option>
                                <option value="Kabupaten Bekasi">Kabupaten Bekasi</option>
                            </optgroup>
                        </select>

                        {{-- Provinsi --}}
                        <select id="provinsi" name="provinsi" class="border-none rounded-2xl p-4 shadow-sm font-bold text-sm focus:ring-2 focus:ring-[#5b6236]">
                            <option value="DKI Jakarta">DKI Jakarta</option>
                            <option value="Jawa Barat">Jawa Barat</option>
                            <option value="Banten">Banten</option>
                        </select>

                        <input type="text" placeholder="Kode Pos" class="border-none rounded-2xl p-4 shadow-sm font-bold text-sm">
                    </div>

                    {{-- MAPS --}}
                    <div class="relative h-[350px] rounded-[40px] overflow-hidden border-8 border-white shadow-xl bg-white">
                        <div id="map-create" style="height: 100%;"></div>
                        <input type="hidden" id="lat" name="lat">
                        <input type="hidden" id="lng" name="lng">
                    </div>

                    <button type="button" onclick="syncMap()" class="w-full bg-[#5b6236] text-white py-6 rounded-[25px] font-black uppercase tracking-[0.2em] text-xs shadow-xl hover:brightness-110 transition-all">
                        Sinkronkan Alamat ke Peta
                    </button>
                </div>

                <button type="submit" class="w-full bg-stone-900 text-white py-8 rounded-[30px] font-black uppercase tracking-[0.3em] text-sm mt-8 shadow-2xl hover:bg-[#5b6236] transition-all">
                    Launch Data Campaign ↗
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    let map, marker;

    document.addEventListener('DOMContentLoaded', function() {
        const defaultPos = [-6.2088, 106.8456]; 
        
        map = L.map('map-create', { 
            zoomControl: false, 
            attributionControl: false 
        }).setView(defaultPos, 12);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

        marker = L.marker(defaultPos, { draggable: true }).addTo(map);

        marker.on('dragend', function(e) {
            document.getElementById('lat').value = e.target.getLatLng().lat;
            document.getElementById('lng').value = e.target.getLatLng().lng;
        });
    });

    async function syncMap() {
        const jalan = document.getElementById('jalan').value;
        const kota = document.getElementById('kota').value;
        const provinsi = document.getElementById('provinsi').value;
        
        if(!jalan || !kota) {
            alert("Harap isi Nama Jalan dan Pilih Kota!");
            return;
        }

        const fullAddr = `${jalan}, ${kota}, ${provinsi}`;

        try {
            const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(fullAddr)}`);
            const data = await res.json();
            
            if(data.length > 0) {
                const pos = [data[0].lat, data[0].lon];
                map.setView(pos, 16);
                marker.setLatLng(pos);
                document.getElementById('lat').value = data[0].lat;
                document.getElementById('lng').value = data[0].lon;
            } else {
                alert("Lokasi tidak ditemukan. Silakan geser pin manual ke titik yang benar.");
            }
        } catch (e) {
            console.error("Sinkron gagal", e);
        }
    }
</script>
@endsection