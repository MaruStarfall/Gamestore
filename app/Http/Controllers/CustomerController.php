<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Game;
use App\Models\Payment;

class CustomerController extends Controller
{
    private function checkCustomer()
    {
        if (!Auth::check() || Auth::user()->role !== 'customer') {
            abort(403, 'Akses ditolak. Hanya customer yang dapat mengakses halaman ini.');
        }
    }

    /**
     * Dashboard Customer
     */
    public function dashboard()
    {
        $this->checkCustomer();

        $user = Auth::user();
        $totalGame = Payment::where('customer_id', $user->id)
            ->where('payment_status', 'success')
            ->count();

        $totalSpent = Payment::where('customer_id', $user->id)
            ->where('payment_status', 'success')
            ->sum('amount');

        return view('customer.dashboard', compact('user', 'totalGame', 'totalSpent'));
    }

    public function dashboardCustomer()
{
    $this->checkCustomer();
    // ambil maksimal 25 game dengan rating tertinggi
    $games = Game::with(['ratings.user', 'images'])
                ->where('is_custom', false) // hanya game standar
                ->withAvg('ratings', 'rating')
                ->orderByDesc('ratings_avg_rating')
                ->take(25)
                ->get();

    return view('dashboard', compact('games'));
}
public function getReviews(Game $game)
    {
        return response()->json(
            $game->ratings()
                ->with('user:id,name')
                ->get()
        );
    }


    /**
     * Katalog Game
     */
    public function katalog()
{
    $this->checkCustomer();

    // Ambil hanya game standar/non-custom yang publish
    $games = Game::with('images')
        ->where('status', 'publish')
        ->where('is_custom', false) // hanya game standar
        ->latest()
        ->get();

    $payments = Payment::where('customer_id', Auth::id())->get();

    return view('customer.katalog', compact('games', 'payments'));
}


    /**
     * Proses Pembelian Game
     */
    public function beli($id)
    {
        $this->checkCustomer();

        $game = Game::findOrFail($id);

        // Simulasi pembayaran (langsung sukses)
        Payment::create([
            'customer_id'     => Auth::id(),
            'game_id'         => $game->id,
            'amount'          => $game->promo_price ?? $game->price,
            'payment_status'  => 'success',
            'transaction_id'  => 'TX-' . strtoupper(uniqid()),
            'payment_date'    => now(),
        ]);

        return redirect()->route('customer.katalog')
            ->with('success', 'Pembelian berhasil! Anda bisa mengunduh game.');
    }

    /**
     * Halaman Chat
     */
    public function chats()
{
    $this->checkCustomer();

    $chats = Chat::with(['game', 'messages.sender'])
                 ->where('customer_id', Auth::id())
                 ->latest()
                 ->get();
    
    

    return view('customer.chat.index', compact('chats'));
}

public function chatDetail($id)
{
    $this->checkCustomer();

    // Cari chat berdasarkan ID yang diklik dari daftar
    $chat = Chat::with('game')->findOrFail($id);

    // Keamanan: Pastikan user hanya bisa buka chat miliknya sendiri
    if ($chat->customer_id != Auth::id()) {
        abort(403);
    }

    // UPDATE: Ubah pesan admin (sender_id: 3) menjadi terbaca
    $chat->messages()
         ->where('sender_id', 3) // Mengikuti logika fungsi katalog Anda
         ->where('is_read', 0)
         ->update(['is_read' => 1]);

    // Ambil semua pesan untuk ditampilkan di halaman detail
    $messages = $chat->messages()->with('sender')->latest()->get();
    $game = $chat->game;

    // Arahkan ke view detail chat (pastikan path view-nya benar)
    return view('customer.chat', compact('chat', 'game', 'messages'));
}

public function sendMessage(Request $request, $chatId)
{
    $this->checkCustomer();

    // 1. Validasi: Message boleh kosong jika ada file, File maks 5MB
    $request->validate([
        'message' => 'nullable|string', 
        'file'    => 'nullable|file|max:5120', // 5120 KB = 5MB
    ]);

    // Tambahan: Pastikan setidaknya salah satu terisi
    if (!$request->message && !$request->hasFile('file')) {
        return redirect()->back()->with('error', 'Kirim pesan atau file.');
    }

    $chat = Chat::where('customer_id', Auth::id())->findOrFail($chatId);

    // 2. Logika Upload File
    $filePath = null;
    if ($request->hasFile('file')) {
        // Simpan ke storage/app/public/chat_files
        $filePath = $request->file('file')->store('chat_files', 'public');
    }

    // 3. Simpan ke Database
    $chat->messages()->create([
        'sender_id' => Auth::id(),
        'message'   => $request->message,
        'file_path' => $filePath, // Pastikan kolom ini sudah ada di tabel chat_messages
    ]);

    return redirect()->back();
}
public function chat($gameId)
{
    $customerId = Auth::id();

    $game = Game::findOrFail($gameId); // pastikan game ada

    // Ambil chat jika sudah ada, atau buat baru
    $chat = Chat::firstOrCreate(
        ['game_id' => $game->id, 'customer_id' => $customerId]
    );

    // Update pesan admin jadi read
    $chat->messages()
         ->where('sender_id', 3)
         ->where('is_read', 0)
         ->update(['is_read' => 1]);

    $messages = $chat->messages()->with('sender')->latest()->get();

    return view('customer.chat', compact('chat', 'game', 'messages'));
}

public function fetch($chatId)
{
    $chat = Chat::findOrFail($chatId);

    $messages = $chat->messages()->with('sender')->latest()->get();

    return view('customer.partials.chat-messages', compact('messages'))->render();
}

public function purchaseHistory()
{
    $this->checkCustomer();
    $customer = Auth::id(); // jika pakai auth customer

    $payments = Payment::with('game')
                ->where('customer_id', $customer)
                ->where('payment_status', 'success')
                ->latest('payment_date')
                ->get();

    return view('customer.purchase-history', compact('payments'));
}




}
