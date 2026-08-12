<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminRequestController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerRequestController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\GameRatingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MidtransController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard dummy (hanya untuk user login)
Route::get('/dashboard', function() {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // CRUD Game (tanpa resource)
    Route::get('/admin/games', [GameController::class, 'index'])->name('admin.games.index');
    Route::get('/admin/games/request', [GameController::class, 'indexrequest'])->name('admin.games.indexrequest');
    Route::get('/admin/games/create', [GameController::class, 'create'])->name('admin.games.create');
    Route::post('/admin/games/store', [GameController::class, 'store'])->name('admin.games.store');
    Route::get('/admin/games/edit/{id}', [GameController::class, 'edit'])->name('admin.games.edit');
    Route::post('/admin/games/update/{id}', [GameController::class, 'update'])->name('admin.games.update');
    Route::get('/admin/games/delete/{id}', [GameController::class, 'destroy'])->name('admin.games.delete');
    Route::get('/admin/storagerequest', [AdminRequestController::class, 'index'])->name('admin.storagerequest');
    Route::get('/admin/storagerequest/{id}/{status}', [AdminRequestController::class, 'updateStatus'])->name('admin.storagerequest.update');
    Route::get('/admin/uploadrequest', [AdminRequestController::class, 'uploadRequestView'])->name('admin.uploadrequest');
    Route::post('/admin/uploadrequest/{id}', [AdminRequestController::class, 'uploadGame'])->name('admin.uploadrequest.upload');
    Route::post('/admin/storagerequest/{id}/{status}', [AdminRequestController::class, 'updateStatus'])->name('admin.updatestatus');
    Route::get('chatsAdmin', [AdminController::class, 'chats'])->name('admin.chat.index');
    Route::get('chatsadmin/{id}', [AdminController::class, 'chatDetail'])->name('admin.chat.detail');
    Route::post('chatsadmin/{id}/send', [AdminController::class, 'sendMessage'])->name('admin.chat.send');
    Route::get('/admin/games/{id}/chat', [GameController::class, 'openChat'])->name('admin.games.chat');
    Route::post('/admin/uploadrequest/lock/{requestId}', [AdminRequestController::class, 'lockForm'])->name('admin.uploadrequest.lock');
    Route::get('/admin/laporan', [AdminController::class, 'laporan'])
     ->name('admin.laporan');
     Route::get('/admin/laporan/export', [AdminController::class, 'exportExcel'])
    ->name('admin.laporan.export');
    Route::get('/admin/review', [GameRatingController::class, 'reviewList'])->name('admin.review');


});

Route::middleware(['auth'])->group(function () {
    Route::get('/customer/dashboard', [CustomerController::class, 'dashboard'])->name('customer.dashboard');
    Route::get('/customer/katalog', [CustomerController::class, 'katalog'])->name('customer.katalog');
    Route::post('/customer/beli/{id}', [CustomerController::class ,'beli'])->name('customer.beli');
    Route::get('/customer/chat/{game_id?}', [CustomerController::class, 'chat'])->name('customer.chat');
    Route::get('/customer/request', [CustomerRequestController::class, 'create'])->name('customer.request');
    Route::post('/customer/request', [CustomerRequestController::class, 'store'])->name('customer.request.store');
    Route::get('/customer/requestdata', [CustomerRequestController::class, 'index'])->name('customer.requestdata');
    Route::get('/customer/katalogrequest', [CustomerRequestController::class, 'index2'])
        ->name('customer.katalogrequest');
    Route::post('/customer/request/beli/{game_id}', [CustomerRequestController::class, 'beli'])
        ->name('customer.request.beli');
    Route::get('chats', [CustomerController::class, 'chats'])->name('customer.chat.index');
    Route::get('chats/{id}', [CustomerController::class, 'chatDetail'])->name('customer.chat.detail');
    Route::post('chats/{id}/send', [CustomerController::class, 'sendMessage'])->name('customer.chat.send');
    // Customer arah chat
    Route::get('/customer/chat/{game}', [CustomerController::class, 'chat'])
     ->name('customer.chat');
    Route::post('/customer/chat/send/{chat}', [CustomerController::class, 'sendMessage'])
    ->name('customer.sendMessage');
    Route::get('/customer/chat/{chat}/fetch', [CustomerController::class, 'fetch'])
    ->name('customer.chat.fetch');
    Route::post('/game/{id}/rating', [GameRatingController::class, 'store'])
     ->name('game.rating.store');
     Route::get('/customer/dashboard', [CustomerController::class, 'dashboardCustomer'])
     ->name('customer.dashboard');
     Route::get('/customer/reviews/{game}', [CustomerController::class, 'getReviews']);
     Route::get('/riwayat-pembelian', [CustomerController::class, 'purchaseHistory'])->name('customer.purchase.history');

});

Route::middleware(['auth'])->group(function () {
    Route::get('/midtrans/pay/{game_id}', [MidtransController::class, 'createTransaction']);
    Route::post('/midtrans/callback', [MidtransController::class, 'callback'])->name('midtrans.callback');
    Route::get('/payment/success', function() {
    return view('customer.success');})->name('payment.success.view');
    Route::post('/midtrans/success', [MidtransController::class, 'storeSuccess'])->name('midtrans.success');

});
    