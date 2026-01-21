@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-6">
    {{-- Header --}}
    <div class="mb-12">
        <a href="{{ route('admin.index') }}" class="text-[10px] font-black uppercase tracking-[0.2em] text-stone-400 hover:text-[#5b6236] transition-colors flex items-center gap-2">
            <span class="text-lg">←</span> Kembali ke Dashboard
        </a>
        <h1 class="text-6xl font-black text-stone-900 uppercase italic tracking-tighter leading-none mt-6">
            Update <br><span class="text-[#5b6236]">Campaign.</span>
        </h1>
    </div>

    <form action="{{ route('campaign.update', $campaign->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            {{-- SISI KIRI: DATA UTAMA --}}
            <div class="lg:col-span-4 space-y-8">
                <div class="bg-white p-8 rounded-[50px] border border-stone-100 shadow-sm space-y-6">
                    <div>
                        <label class="text-[10px] font-black uppercase text-stone-400 mb-2 block ml-4 tracking-widest">Nama Bencana</label>
                        <input type="text" name="nama_bencana" value="{{ $campaign->nama_bencana }}" required 
                               class="w-full px-6 py-4 bg-stone-50 rounded-2xl outline-none border-none font-black text-stone-800 focus:ring-2 focus:ring-[#5b6236]">
                    </div>

                    <div>
                        <label class="text-[10px] font-black uppercase text-stone-400 mb-2 block ml-4 tracking-widest">Ganti Foto (Opsional)</label>
                        @if($campaign->gambar)
                            <img src="{{ asset('storage/' . $campaign->gambar) }}" class="w-full h-32 object-cover rounded-[30px] mb-4 border border-stone-100">
                        @endif
                        <input type="file" name="gambar" class="w-full px-4 py-3 bg-[#5b6236]/5 rounded-2xl text-[10px] font-black border-2 border-dashed border-[#5b6236]/20">
                    </div>

                    <div>
                        <label class="text-[10px] font-black uppercase text-stone-400 mb-2 block ml-4 tracking-widest">Deskripsi</label>
                        <textarea name="deskripsi" rows="4" required class="w-full px-6 py-4 bg-stone-50 rounded-2xl outline-none font-bold italic border-none text-sm focus:ring-2 focus:ring-[#5b6236]">{{ $campaign->deskripsi }}</textarea>
                    </div>
                </div>

                <div class="bg-stone-900 p-8 rounded-[40px] text-white">
                    <label class="text-[10px] font-black text-[#a4ad8a] mb-4 block tracking-widest uppercase italic">Tingkat Urgensi</label>
                    <select name="tingkat_genting" class="w-full bg-stone-800 border-none rounded-2xl py-4 px-6 font-black uppercase text-xs">
                        <option value="rendah" {{ $campaign->tingkat_genting == 'rendah' ? 'selected' : '' }}>Rendah</option>
                        <option value="sedang" {{ $campaign->tingkat_genting == 'sedang' ? 'selected' : '' }}>Sedang</option>
                        <option value="darurat" {{ $campaign->tingkat_genting == 'darurat' ? 'selected' : '' }}>Darurat</option>
                    </select>
                </div>
            </div>

            {{-- SISI KANAN: ALAMAT & MAPS --}}
            <div class="lg:col-span-8 space-y-8">
                <div class="bg-stone-50 p-10 rounded-[60px] border border-stone-100 space-y-6 shadow-inner">
                    <p class="text-[11px] font-black text-[#5b6236] uppercase tracking-[0.3em] mb-6 px-4 italic">📍 Update Alamat Detail Jabodetabek & Pin Maps</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <input type="text" id="nama_jalan" placeholder="Nama Jalan / Patokan" class="addr-input w-full px-6 py-3.5 bg-white rounded-xl border-none font-bold text-sm shadow-sm focus:ring-2 focus:ring-[#5b6236]">
                            
                            <div class="grid grid-cols-2 gap-4">
                                <input type="text" id="rt_rw" placeholder="RT/RW" class="addr-input px-6 py-3.5 bg-white rounded-xl border-none font-bold text-sm shadow-sm">
                                <input type="text" id="kelurahan" placeholder="Kelurahan" class="addr-input px-6 py-3.5 bg-white rounded-xl border-none font-bold text-sm shadow-sm">
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <input type="text" id="kecamatan" placeholder="Kecamatan" class="addr-input px-6 py-3.5 bg-white rounded-xl border-none font-bold text-sm shadow-sm">
                                
                                {{-- Dropdown Kota Detail Jabodetabek --}}
                                <select id="kota" class="addr-input px-6 py-3.5 bg-white rounded-xl border-none font-bold text-sm shadow-sm cursor-pointer">
                                    <option value="">Pilih Kota/Kabupaten</option>
                                    <optgroup label="DKI Jakarta">
                                        <option value="Jakarta Pusat">Jakarta Pusat</option>
                                        <option value="Jakarta Selatan">Jakarta Selatan</option>
                                        <option value="Jakarta Timur">Jakarta Timur</option>
                                        <option value="Jakarta Barat">Jakarta Barat</option>
                                        <option value="Jakarta Utara">Jakarta Utara</option>
                                    </optgroup>
                                    <optgroup label="Banten">
                                        <option value="Tangerang Selatan">Tangerang Selatan</option>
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
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                {{-- Dropdown Provinsi Khusus Jabodetabek --}}
                                <select id="provinsi" name="provinsi" class="addr-input px-6 py-3.5 bg-white rounded-xl border-none font-bold text-sm shadow-sm cursor-pointer">
                                    <option value="DKI Jakarta">DKI Jakarta</option>
                                    <option value="Jawa Barat">Jawa Barat</option>
                                    <option value="Banten">Banten</option>
                                </select>

                                <input type="text" id="kode_pos" placeholder="Kode Pos" class="addr-input px-6 py-3.5 bg-white rounded-xl border-none font-bold text-sm shadow-sm">
                            </div>
                        </div>

                        {{-- CONTAINER MAP --}}
                        <div class="space-y-4">
                            <div id="map-edit-campaign" style="height: 300px; width: 100%;" class="rounded-[45px] border-8 border-white shadow-2xl bg-stone-200 z-0"></div>
                            <p class="text-[9px] font-black text-center text-stone-400 uppercase italic">Seret pin untuk posisi lebih akurat</p>
                        </div>
                    </div>

                    <input type="hidden" name="lokasi" id="full_address" value="{{ $campaign->lokasi }}">
                    <input type="hidden" name="lat" id="lat" value="{{ $campaign->lat }}">
                    <input type="hidden" name="lng" id="lng" value="{{ $campaign->lng }}">
                    
                    <button type="button" onclick="updateMapLocation()" class="w-full py-4 bg-[#5b6236] text-white text-[10px] font-black uppercase rounded-2xl shadow-xl hover:bg-stone-900 transition-all tracking-[0.2em]">
                        Sinkronkan Alamat & Peta
                    </button>
                </div>

                <button type="submit" class="w-full py-6 bg-stone-900 text-white font-black uppercase rounded-[30px] shadow-2xl hover:bg-[#5b6236] transition-all text-xs tracking-[0.4em]">
                    Update Data Campaign
                </button>
            </div>
        </div>
    </form>
</div>

{{-- Leaflet Assets --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    let mapEdit, markerEdit;

    function initEditMap() {
        const initialLat = {{ $campaign->lat ?? -6.2088 }};
        const initialLng = {{ $campaign->lng ?? 106.8456 }};
        const pos = [initialLat, initialLng];

        mapEdit = L.map('map-edit-campaign', { 
            zoomControl: false, 
            attributionControl: false 
        }).setView(pos, 16);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(mapEdit);

        markerEdit = L.marker(pos, { draggable: true }).addTo(mapEdit);

        markerEdit.on('dragend', function() {
            let latlng = markerEdit.getLatLng();
            document.getElementById('lat').value = latlng.lat;
            document.getElementById('lng').value = latlng.lng;
        });

        setTimeout(() => { mapEdit.invalidateSize(); }, 500);
    }

    function updateMapLocation() {
        const jalan = document.getElementById('nama_jalan').value;
        const kel = document.getElementById('kelurahan').value;
        const kec = document.getElementById('kecamatan').value;
        const kota = document.getElementById('kota').value;
        const prov = document.getElementById('provinsi').value;
        const posCode = document.getElementById('kode_pos').value;

        const fullAddr = `${jalan}, ${kel}, ${kec}, ${kota}, ${posCode}, ${prov}, Indonesia`;
        document.getElementById('full_address').value = fullAddr;

        if (kota && jalan) {
            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(fullAddr)}&limit=1`)
            .then(res => res.json())
            .then(data => {
                if (data.length > 0) {
                    const newPos = [data[0].lat, data[0].lon];
                    mapEdit.flyTo(newPos, 18);
                    markerEdit.setLatLng(newPos);
                    document.getElementById('lat').value = data[0].lat;
                    document.getElementById('lng').value = data[0].lon;
                }
            });
        }
    }

    document.querySelectorAll('.addr-input').forEach(el => {
        el.addEventListener('blur', updateMapLocation);
    });

    document.addEventListener('DOMContentLoaded', initEditMap);
</script>
@endsection