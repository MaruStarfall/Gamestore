<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RequestGame;

class CustomerRequestController extends Controller
{
    private function checkCustomer()
    {
        if (Auth::user()->role !== 'customer') {
            abort(403, 'Hanya customer yang dapat mengakses halaman ini.');
        }
    }

    /** Form request game */
    public function create()
    {
        $this->checkCustomer();
        return view('customer.request');
    }

    /** Simpan request game */
    public function store(Request $request)
    {
        $this->checkCustomer();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'storyline' => 'required|string',
            'budget' => 'required|numeric|min:0',
        ]);

        RequestGame::create([
            'customer_id' => Auth::id(),
            'title' => $validated['title'],
            'storyline' => $validated['storyline'] ?? null,
            'budget' => $validated['budget'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->route('customer.requestdata')
            ->with('success', 'Permintaan game berhasil dikirim! Tunggu konfirmasi admin.');
    }

    /** Lihat status permintaan */
    public function index()
    {
        $this->checkCustomer();
        $requests = RequestGame::where('customer_id', Auth::id())->latest()->get();
        return view('customer.requestdata', compact('requests'));
    }
    public function index2()
{
    $this->checkCustomer();

    $userId = Auth::id();

    // Hanya ambil game hasil request milik user yang login dan sudah publish
    $games = Game::with('images')
        ->where('is_custom', 1)         // game hasil request
        ->where('customer_id', $userId) // milik user ini
        ->where('status', 'publish')    // sudah publish
        ->latest()
        ->get();

    // Ambil payment milik user ini
    $payments = Payment::where('customer_id', $userId)->get();

    return view('customer.katalogrequest', compact('games', 'payments'));
}

    public function beli($game_id)
    {
        $this->checkCustomer();

        $game = Game::findOrFail($game_id);

        // Simulasi pembayaran langsung sukses (bisa nanti diganti Midtrans)
        Payment::create([
            'customer_id' => Auth::id(),
            'game_id' => $game->id,
            'amount' => $game->promo_price ?? $game->price,
            'payment_status' => 'success',
            'transaction_id' => 'TX-' . strtoupper(uniqid()),
            'payment_date' => now(),
        ]);

        return redirect()->route('customer.katalogrequest')
            ->with('success', 'Pembelian berhasil! Anda bisa mengunduh game.');
    }

}
