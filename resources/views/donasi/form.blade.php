@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-10 px-6">
    <div class="bg-white p-12 rounded-[60px] border border-stone-100 shadow-[0_40px_80px_-20px_rgba(0,0,0,0.1)]">
        <div class="mb-10 text-center md:text-left">
            <h2 class="text-4xl font-black text-stone-900 uppercase italic mb-2 tracking-tighter">
                Form <span class="text-[#5b6236]">Donasi.</span>
            </h2>
            <p class="text-stone-400 text-xs font-bold uppercase mb-4 italic tracking-wide">
                Bencana: {{ $kebutuhan->campaign->nama_bencana }}
            </p>
        </div>

        <form action="{{ route('donatur.donasi.store') }}" method="POST" enctype="multipart/form-data" class="space-y-10">
            @csrf
            <input type="hidden" name="kebutuhan_id" value="{{ $kebutuhan->id }}">

            {{-- INPUT JUMLAH --}}
            <div class="max-w-md">
                <label class="block text-[10px] font-black uppercase text-stone-400 mb-2 ml-6 tracking-widest">
                    {{ $kebutuhan->jenis == 'dana' ? 'Nominal Dana (Rp)' : 'Jumlah Unit (' . $kebutuhan->nama_item . ')' }}
                </label>
                <input type="number" name="jumlah" required class="w-full px-8 py-5 bg-stone-50 border-none rounded-[30px] outline-none focus:ring-4 focus:ring-[#5b6236]/10 transition font-black text-lg" placeholder="0">
            </div>

            @if($kebutuhan->jenis == 'barang')
                {{-- FORM BARANG DENGAN MAPS --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                    <div class="lg:col-span-7 space-y-6">
                        <div class="bg-stone-50 p-10 rounded-[50px] border border-stone-100 space-y-4 shadow-inner">
                            <p class="text-[11px] font-black text-[#5b6236] uppercase tracking-[0.3em] mb-4 px-2 italic">📍 Lokasi Penjemputan (Jabodetabek)</p>
                            
                            <input type="text" id="nama_jalan" placeholder="Nama Jalan / Komplek / No. Rumah" class="addr-input w-full px-6 py-4 bg-white rounded-2xl border-none font-bold text-sm shadow-sm outline-none">
                            
                            <div class="grid grid-cols-2 gap-4">
                                <input type="text" id="rt_rw" placeholder="RT/RW" class="addr-input px-6 py-4 bg-white rounded-2xl border-none font-bold text-sm shadow-sm outline-none">
                                <input type="text" id="kelurahan" placeholder="Kelurahan" class="addr-input px-6 py-4 bg-white rounded-2xl border-none font-bold text-sm shadow-sm outline-none">
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <input type="text" id="kecamatan" placeholder="Kecamatan" class="addr-input px-6 py-4 bg-white rounded-2xl border-none font-bold text-sm shadow-sm outline-none">
                                <select id="kota" class="addr-input px-6 py-4 bg-white rounded-2xl border-none font-bold text-sm shadow-sm outline-none cursor-pointer">
                                    <option value="">Pilih Kota/Kabupaten</option>
                                    <optgroup label="DKI Jakarta">
                                        <option value="Jakarta Pusat">Jakarta Pusat</option>
                                        <option value="Jakarta Selatan">Jakarta Selatan</option>
                                        <option value="Jakarta Timur">Jakarta Timur</option>
                                        <option value="Jakarta Barat">Jakarta Barat</option>
                                        <option value="Jakarta Utara">Jakarta Utara</option>
                                    </optgroup>
                                    <option value="Bogor">Bogor</option>
                                    <option value="Depok">Depok</option>
                                    <option value="Tangerang">Tangerang</option>
                                    <option value="Bekasi">Bekasi</option>
                                </select>
                            </div>
                            
                            <input type="hidden" name="alamat_penjemputan" id="full_address">
                            <input type="hidden" id="donatur_lat" name="lat">
                            <input type="hidden" id="donatur_lng" name="lng">
                        </div>
                        
                        <div class="px-6">
                            <label class="block text-[10px] font-black uppercase text-stone-400 mb-2 ml-2 tracking-widest">Estimasi Berat (Kg)</label>
                            <input type="number" name="berat" placeholder="0" class="w-full px-8 py-4 bg-stone-50 border-none rounded-2xl outline-none font-bold">
                        </div>
                    </div>

                    <div class="lg:col-span-5 space-y-6">
                        <div id="map-routing" class="w-full h-[400px] rounded-[55px] border-8 border-white shadow-2xl bg-stone-50"></div>
                        <div id="status-info" class="p-6 bg-[#5b6236]/5 rounded-[30px] text-center font-black text-[#5b6236] uppercase italic text-xs">Lengkapi alamat untuk sinkronisasi peta</div>
                    </div>
                </div>

            @else
                {{-- FORM DANA DENGAN PILIHAN BANK/E-WALLET DIPISAH --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                    
                    <div class="lg:col-span-7">
                        <div class="bg-stone-50 p-10 rounded-[50px] border border-stone-100 shadow-inner space-y-8">
                            <p class="text-[11px] font-black text-[#5b6236] uppercase tracking-[0.3em] italic">💳 Metode Pembayaran</p>
                            
                            {{-- Langkah 1: Pilih Kategori --}}
                            <div>
                                <label class="block text-[10px] font-black uppercase text-stone-400 mb-2 ml-4 tracking-widest">Pilih Kategori</label>
                                <select id="kategori_pembayaran" class="w-full px-8 py-5 bg-white border-none rounded-3xl outline-none font-black text-stone-700 shadow-sm cursor-pointer" onchange="updateDetailPembayaran()">
                                    <option value="">-- Pilih Kategori --</option>
                                    <option value="bank">Transfer Bank</option>
                                    <option value="ewallet">E-Wallet (Digital Pay)</option>
                                </select>
                            </div>

                            {{-- Langkah 2: Pilih Detail (Bank/E-Wallet) --}}
                            <div id="wrapper_detail_pembayaran" style="display: none;">
                                <label class="block text-[10px] font-black uppercase text-stone-400 mb-2 ml-4 tracking-widest" id="label_detail">Pilih Bank</label>
                                <select name="metode_pembayaran" id="detail_pembayaran" required class="w-full px-8 py-5 bg-white border-none rounded-3xl outline-none font-black text-[#5b6236] shadow-sm cursor-pointer">
                                </select>

                                {{-- Info Rekening --}}
                                <div id="info_rekening" class="mt-6 p-8 bg-white rounded-[35px] border border-stone-100 hidden">
                                    <p class="text-[9px] font-black text-stone-400 uppercase tracking-widest mb-1">Tujuan Transfer:</p>
                                    <p class="text-xl font-black text-stone-900 italic" id="text_rekening">-</p>
                                    <p class="text-[10px] font-bold text-[#5b6236] uppercase tracking-tighter mt-1">A/N VISOULGIVE FOUNDATION</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Upload Bukti --}}
                    <div class="lg:col-span-5 flex flex-col justify-center">
                        <div class="p-12 bg-[#5b6236]/5 border-2 border-dashed border-[#5b6236]/20 rounded-[60px] text-center">
                            <label class="block text-[10px] font-black uppercase text-[#5b6236] mb-4 tracking-widest">Upload Bukti Transfer</label>
                            <input type="file" name="bukti_transfer" required class="text-[10px] font-black text-stone-500 mx-auto block w-full">
                        </div>
                    </div>
                </div>
            @endif

            <div class="pt-10 border-t border-stone-100 text-center">
                <button type="submit" class="w-full md:w-auto px-20 py-6 bg-stone-900 text-white font-black uppercase tracking-[0.3em] text-xs rounded-[30px] shadow-xl hover:bg-[#5b6236] transition-all duration-500 active:scale-95">
                    Konfirmasi Donasi
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Leaflet Assets untuk Barang --}}
@if($kebutuhan->jenis == 'barang')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    let map, marker;
    function initMapDonasi() {
        const defaultPos = [-6.2088, 106.8456];
        map = L.map('map-routing', { zoomControl: false, attributionControl: false }).setView(defaultPos, 11);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
        marker = L.marker(defaultPos, { draggable: true }).addTo(map);
        marker.on('dragend', function() {
            let pos = marker.getLatLng();
            document.getElementById('donatur_lat').value = pos.lat;
            document.getElementById('donatur_lng').value = pos.lng;
        });
    }
    function updateMap() {
        let jalan = document.getElementById('nama_jalan').value;
        let kota = document.getElementById('kota').value;
        let query = `${jalan}, ${kota}, Indonesia`;
        document.getElementById('full_address').value = query;
        if (kota && jalan) {
            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=1`)
            .then(res => res.json()).then(data => {
                if (data.length > 0) {
                    let newPos = [data[0].lat, data[0].lon];
                    map.flyTo(newPos, 18);
                    marker.setLatLng(newPos);
                    document.getElementById('donatur_lat').value = data[0].lat;
                    document.getElementById('donatur_lng').value = data[0].lon;
                    document.getElementById('status-info').innerText = "📍 Lokasi Ditemukan";
                }
            });
        }
    }
    document.querySelectorAll('.addr-input').forEach(input => input.addEventListener('blur', updateMap));
    window.onload = initMapDonasi;
</script>
@endif

{{-- Logic JS untuk Dana --}}
<script>
    function updateDetailPembayaran() {
        const kategori = document.getElementById('kategori_pembayaran').value;
        const wrapper = document.getElementById('wrapper_detail_pembayaran');
        const detailSelect = document.getElementById('detail_pembayaran');
        const label = document.getElementById('label_detail');
        const infoRek = document.getElementById('info_rekening');
        const textRek = document.getElementById('text_rekening');

        detailSelect.innerHTML = '';
        infoRek.classList.add('hidden');

        if (kategori === 'bank') {
            label.innerText = 'Pilih Bank';
            const options = [
                { val: 'BCA', text: 'BCA (Bank Central Asia)', rek: '123-456-7890' },
                { val: 'MANDIRI', text: 'MANDIRI (Bank Mandiri)', rek: '8899-1122-3344' }
            ];
            options.forEach(opt => {
                let el = document.createElement('option');
                el.value = opt.val;
                el.text = opt.text;
                el.dataset.rek = opt.rek;
                detailSelect.add(el);
            });
            wrapper.style.display = 'block';
            showRekening();
        } else if (kategori === 'ewallet') {
            label.innerText = 'Pilih E-Wallet';
            const options = [
                { val: 'GOPAY', text: 'GOPAY', rek: '0812-3456-7890' },
                { val: 'OVO', text: 'OVO', rek: '0812-3456-7890' }
            ];
            options.forEach(opt => {
                let el = document.createElement('option');
                el.value = opt.val;
                el.text = opt.text;
                el.dataset.rek = opt.rek;
                detailSelect.add(el);
            });
            wrapper.style.display = 'block';
            showRekening();
        } else {
            wrapper.style.display = 'none';
        }
    }

    function showRekening() {
        const detailSelect = document.getElementById('detail_pembayaran');
        const infoRek = document.getElementById('info_rekening');
        const textRek = document.getElementById('text_rekening');
        if(detailSelect.options[detailSelect.selectedIndex]) {
            infoRek.classList.remove('hidden');
            textRek.innerText = detailSelect.options[detailSelect.selectedIndex].dataset.rek;
        }
    }
    document.getElementById('detail_pembayaran').addEventListener('change', showRekening);
</script>
@endsection