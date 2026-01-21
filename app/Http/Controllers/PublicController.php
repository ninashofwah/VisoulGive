<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Kebutuhan;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index() {
        $campaigns = Campaign::latest()->get();
        return view('welcome', compact('campaigns'));
    }

    public function show($id) {
        $campaign = Campaign::findOrFail($id);
        $kebutuhan = Kebutuhan::where('campaign_id', $id)
                            ->where('is_approved', 1) 
                            ->latest()
                            ->get();

        return view('campaign-detail', compact('campaign', 'kebutuhan'));
    }
}