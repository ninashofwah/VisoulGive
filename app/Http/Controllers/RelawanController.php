<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Donasi;
use App\Models\Kebutuhan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RelawanController extends Controller
{
    public function index() {
        $campaigns = \App\Models\Campaign::all();
    
        $donations = \App\Models\Donasi::with(['user', 'kebutuhan.campaign'])
                        ->whereIn('status_pengiriman', ['picked_up', 'in_warehouse', 'menuju_lokasi', 'pending'])
                        ->latest()
                        ->get();

        $myKebutuhan = \App\Models\Kebutuhan::where('user_id', auth()->id())->latest()->get();

        return view('relawan.index', compact('campaigns', 'donations', 'myKebutuhan'));
    }

    public function storeKebutuhan(Request $request) {
        $request->validate([
            'campaign_id' => 'required',
            'nama_item'   => 'required',
            'target'      => 'required|integer',
        ]);

        Kebutuhan::create([
            'campaign_id' => $request->campaign_id,
            'user_id'     => Auth::id(),
            'nama_item'   => $request->nama_item,
            'target'      => $request->target,
            'jenis'       => $request->jenis ?? 'barang',
            'is_approved' => 0, 
        ]);

        return back()->with('success', 'Kebutuhan diajukan! Menunggu persetujuan Admin.');
    }

    public function konfirmasiDelivered(Request $request, $id) {
        $request->validate(['foto' => 'required|image']);
        $path = $request->file('foto')->store('donasi/delivered', 'public');

        $donasi = Donasi::findOrFail($id);
        $donasi->update([
            'status_pengiriman' => 'delivered',
            'foto_delivered' => $path,
            'status' => 'sampai',
            'tracking_status' => 'Barang telah diterima di lokasi bencana.'
        ]);
        $donasi->kebutuhan->increment('terkumpul', $donasi->jumlah);

        return back()->with('success', 'Status: Delivered!');
    }
}