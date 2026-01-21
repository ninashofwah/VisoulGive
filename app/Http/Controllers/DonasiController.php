<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\Campaign;
use App\Models\Kebutuhan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DonasiController extends Controller
{
    public function create($id) {
        $campaign = Campaign::findOrFail($id);
    
        $kebutuhan = Kebutuhan::where('campaign_id', $id)
                                ->where('is_approved', 1)
                                ->get();

        return view('donasi.create', compact('campaign', 'kebutuhan'));
    }

    public function konfirmasiJemput(Request $request, $id) {
        $path = $request->file('foto')->store('bukti_jemput', 'public');

        \App\Models\Donasi::where('id', $id)->update([
            'status_pengiriman' => 'picked_up',
            'foto_penjemputan' => $path
        ]);
    
        return back()->with('success', 'Barang telah dibawa kurir!');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jumlah' => 'required|numeric',
            'lat' => 'required',
            'lng' => 'required',
            'alamat_penjemputan' => 'required',
        ]);

        $donasi = new Donasi();
        $donasi->user_id = Auth::id();
        $donasi->kebutuhan_id = $request->kebutuhan_id;
        $donasi->jumlah = $request->jumlah;
        $donasi->lat = $request->lat;
        $donasi->lng = $request->lng;
        $donasi->alamat_penjemputan = $request->alamat_penjemputan;
        $donasi->status = 'pending'; 
        
        if ($request->hasFile('bukti_transfer')) {
            $path = $request->file('bukti_transfer')->store('bukti_donasi', 'public');
            $donasi->bukti_transfer = $path;
        }

        $donasi->save();

        return redirect()->route('donasi.track', $donasi->id)
                         ->with('success', 'Donasi berhasil dikonfirmasi! Relawan akan segera menghubungi Anda.');
    }

    public function track($id)
    {
        $donasi = Donasi::with(['kebutuhan.campaign', 'relawan'])->findOrFail($id);
        return view('donasi.track', compact('donasi'));
    }    
}