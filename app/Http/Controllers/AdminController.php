<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Kebutuhan;
use App\Models\Donasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::latest()->get();
        $donations = Donasi::with('kebutuhan.campaign')->latest()->get();
        $pendingKebutuhan = Kebutuhan::with(['user', 'campaign'])->where('is_approved', 0)->latest()->get();
        $approvedKebutuhan = Kebutuhan::with(['user', 'campaign'])->where('is_approved', 1)->latest()->get();

    return view('admin.index', compact('campaigns', 'donations', 'pendingKebutuhan', 'approvedKebutuhan'));

    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bencana' => 'required|string|max:255',
            'lokasi'       => 'required|string|max:255',
            'tingkat_genting' => 'required|in:darurat,sedang,rendah',
            'deskripsi'    => 'required|string',
            'gambar'       => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $path = $request->file('gambar')->store('campaigns', 'public');

        Campaign::create([
            'nama_bencana'    => $request->nama_bencana,
            'lokasi'          => $request->lokasi,
            'tingkat_genting' => $request->tingkat_genting,
            'deskripsi'       => $request->deskripsi,
            'gambar'          => $path,
            'lat'             => $request->lat,
            'lng'             => $request->lng,
        ]);

        return redirect()->route('admin.index')->with('success', 'Campaign Bencana berhasil diterbitkan!');
    }

    public function edit($id)
    {
        $campaign = Campaign::findOrFail($id);
        return view('admin.edit', compact('campaign'));
    }

    public function update(Request $request, $id)
    {
        $campaign = Campaign::findOrFail($id);
        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            if ($campaign->gambar) Storage::disk('public')->delete($campaign->gambar);
            $data['gambar'] = $request->file('gambar')->store('campaigns', 'public');
        }

        $campaign->update($data);
        return redirect()->route('admin.index')->with('success', 'Campaign berhasil diperbarui!');
    }

    public function deleteCampaign($id)
    {
        $campaign = Campaign::findOrFail($id);
        if ($campaign->gambar) Storage::disk('public')->delete($campaign->gambar);
        $campaign->delete();
        return redirect()->route('admin.index')->with('success', 'Campaign berhasil dihapus!');
    }

    public function approveKebutuhan($id)
    {
        \App\Models\Kebutuhan::where('id', $id)->update(['is_approved' => 1]);
        return back()->with('success', 'Kebutuhan relawan telah disetujui dan kini tampil di publik!');
    }
    
    public function konfirmasiWarehouse(Request $request, $id) {
        $request->validate(['foto' => 'required|image']);
        $path = $request->file('foto')->store('donasi/warehouse', 'public');

        Donasi::where('id', $id)->update([
            'status_pengiriman' => 'in_warehouse',
            'foto_warehouse' => $path,
            'tracking_status' => 'Barang telah tiba di Gudang Pusat Lembaga.'
        ]);
        
        return back()->with('success', 'Status: In Warehouse!');
    }
}