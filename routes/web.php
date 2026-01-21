<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{PublicController, AdminController, RelawanController, DonaturController, ChatController}; 
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;

// Halaman Publik
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/campaign/{id}', [PublicController::class, 'show'])->name('campaign.show');

// Rute Autentikasi (Breeze)
require __DIR__.'/auth.php';

Route::get('/about', function () { return view('about'); })->name('about');

// Rute Terproteksi Login
Route::middleware(['auth'])->group(function () {

    // CHAT & CONTACT
    Route::get('/contact', [ChatController::class, 'contactPage'])->name('contact');
    Route::post('/chat/send', [ChatController::class, 'userSend'])->name('chat.send');

    // GRUP ADMIN
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('index');
        
        // Management Campaign
        Route::get('/campaign/create', [AdminController::class, 'create'])->name('campaign.create');
        Route::post('/campaign/store', [AdminController::class, 'store'])->name('campaign.store');
        Route::get('/campaign/{id}/edit', [AdminController::class, 'edit'])->name('campaign.edit');
        Route::put('/campaign/{id}/update', [AdminController::class, 'update'])->name('campaign.update');
        Route::delete('/campaign/{id}', [AdminController::class, 'deleteCampaign'])->name('campaign.delete');

        // Approval & Gudang
        Route::post('/kebutuhan/{id}/approve', [AdminController::class, 'approveKebutuhan'])->name('kebutuhan.approve');
        Route::get('/gudang', [AdminController::class, 'gudangIndex'])->name('donasi.gudang.index');
        
        // --- TAMBAHAN BARU: Rute Konfirmasi Warehouse ---
        Route::post('/donasi/{id}/warehouse', [AdminController::class, 'konfirmasiWarehouse'])->name('donasi.warehouse');

        // Messages
        Route::get('/messages', [ChatController::class, 'adminIndex'])->name('chat.index');
        Route::get('/messages/{id}', [ChatController::class, 'adminShow'])->name('chat.show');
        Route::post('/messages/{id}/send', [ChatController::class, 'adminSend'])->name('chat.send');
    });

    // Dashboard Relawan
    Route::prefix('relawan')->name('relawan.')->group(function() {
        Route::get('/dashboard', [RelawanController::class, 'index'])->name('index');
        Route::post('/kebutuhan', [RelawanController::class, 'storeKebutuhan'])->name('kebutuhan.store');
        Route::get('/penerimaan', [RelawanController::class, 'penerimaanIndex'])->name('penerimaan.index');
        
        // --- TAMBAHAN BARU: Rute Konfirmasi Delivered (Foto Sampai Lokasi) ---
        Route::post('/donasi/{id}/delivered', [RelawanController::class, 'konfirmasiDelivered'])->name('donasi.delivered');
        
        // Rute lama (jika masih dipakai)
        Route::post('/donasi/{id}/konfirmasi', [RelawanController::class, 'konfirmasiLokasi'])->name('donasi.lokasi');
    });

    // Dashboard Donatur
    Route::prefix('donatur')->name('donatur.')->group(function() {
        Route::get('/dashboard', [DonaturController::class, 'index'])->name('index');
        Route::get('/donasi/form/{id}', [DonaturController::class, 'create'])->name('donasi.create');
        Route::post('/donasi/store', [DonaturController::class, 'store'])->name('donasi.store');
        Route::get('/donasi/track/{id}', [DonaturController::class, 'track'])->name('donasi.track');
        
        // --- TAMBAHAN BARU: Rute Konfirmasi Pickup ---
        Route::post('/donasi/{id}/pickup', [DonaturController::class, 'konfirmasiPickup'])->name('donasi.pickup');
    });
});