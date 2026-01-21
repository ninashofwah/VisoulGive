<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\Kebutuhan;
use Illuminate\Http\Request;

class DonaturController extends Controller
{
    public function index() {
        $donations = Donasi::where('user_id', auth()->id())->latest()->get();
        return view('donatur.index', compact('donations'));
    }

    public function create($kebutuhan_id) {
        $kebutuhan = Kebutuhan::with('campaign')->findOrFail($kebutuhan_id);
        return view('donasi.form', compact('kebutuhan'));
    }

    public function store(Request $request) {
        $kebutuhan = Kebutuhan::findOrFail($request->kebutuhan_id);
        $sisa = $kebutuhan->target - $kebutuhan->terkumpul;

        if ($request->jumlah > $sisa) {
            return back()->with('error', "Jumlah melebihi sisa kebutuhan ($sisa).");
        }

        $data = [
            'user_id' => auth()->id(),
            'kebutuhan_id' => $request->kebutuhan_id,
            'nama_pengirim' => auth()->user()->name,
            'nama_barang' => $kebutuhan->nama_item,
            'jumlah' => $request->jumlah,
            'tipe_donasi' => $kebutuhan->jenis, 
        ];

        if ($kebutuhan->jenis === 'barang') {
            // ALUR BARANG: Harus lewat tracking
            $data['kota'] = $request->kota;
            $data['berat'] = $request->berat;
            $data['alamat_penjemputan'] = $request->alamat_penjemputan;
            $data['status_pengiriman'] = 'pending';
            $data['tracking_status'] = 'Menunggu konfirmasi pickup dari donatur.';
            $data['status'] = 'pending';
        } else {
            // ALUR DANA: Langsung Sukses (Delivered)
            $data['metode_pembayaran'] = $request->metode_pembayaran;
            $data['status_pengiriman'] = 'delivered'; 
            $data['tracking_status'] = 'Donasi dana diterima. Terima kasih!';
            $data['status'] = 'sampai';
        
            if ($request->hasFile('bukti_transfer')) {
                $data['bukti_transfer'] = $request->file('bukti_transfer')->store('bukti_transfer', 'public');
            }

            // OTOMATIS TAMBAH SALDO CAMPAIGN
            $kebutuhan->increment('terkumpul', $request->jumlah);
        }

        Donasi::create($data);

        return redirect()->route('donatur.index')->with('success', 'Donasi berhasil terkirim!');
    }

    public function track($id) {
        $donasi = Donasi::with('kebutuhan.campaign')->findOrFail($id);
        return view('donasi.track', compact('donasi')); 
    }

    public function konfirmasiPickup(Request $request, $id) {
        $request->validate(['foto' => 'required|image|max:2048']);
        $path = $request->file('foto')->store('donasi/pickup', 'public');

        Donasi::where('id', $id)->update([
            'status_pengiriman' => 'picked_up',
            'foto_pickup' => $path,
            'tracking_status' => 'Barang telah dijemput oleh kurir/donatur.'
        ]);
        
        return back()->with('success', 'Pickup berhasil dikonfirmasi!');
    }
}