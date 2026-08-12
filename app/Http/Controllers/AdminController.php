<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Game;
use App\Models\Laporan;
use App\Models\Payment;
use App\Models\RequestGame;
use Illuminate\Support\Facades\Auth;
use App\Exports\LaporanPenjualanExport;
use Maatwebsite\Excel\Facades\Excel;

class AdminController extends Controller
{

    private function checkAdmin()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak');
        }
    }
    public function dashboard(Request $request)
{
    // ambil tahun dari dropdown, default tahun sekarang
    $year = $request->year ?? now()->year;

    // TOTAL COUNTERS
    $totalGame     = Game::count();
    $totalRequest  = RequestGame::count();
    $totalCustomer = User::where('role', 'customer')->count();

    // TOTAL PEMBAYARAN PER BULAN SESUAI TAHUN
    $paymentPerMonth = Payment::selectRaw('MONTH(payment_date) as month, SUM(amount) as total')
        ->whereYear('payment_date', $year)
        ->groupBy('month')
        ->orderBy('month')
        ->get();

    return view('admin.dashboard', compact(
        'totalGame',
        'totalRequest',
        'totalCustomer',
        'paymentPerMonth',
        'year' // kirim ke blade
    ));
}

    public function chats()
{
    $this->checkAdmin();

    // Ambil semua chat beserta game & customer
    $chats = Chat::with(['game', 'customer'])->latest()->get();

    return view('admin.chat.index', compact('chats'));
}

public function chatDetail($chatId)
{
    $this->checkAdmin();

    $chat = Chat::with(['game', 'customer', 'messages.sender'])
                ->findOrFail($chatId);

    // Tandai semua pesan customer sebagai sudah dibaca
    $chat->messages()
         ->where('sender_id', $chat->customer_id)
         ->where('is_read', 0)
         ->update(['is_read' => 1]);

    return view('admin.chat.detail', compact('chat'));
}


public function sendMessage(Request $request, $chatId)
{
    $request->validate([
        'message' => 'nullable|string',
        'file'    => 'nullable|file|max:5120',
    ]);

    $chat = Chat::findOrFail($chatId);

    $filePath = null;
    if ($request->hasFile('file')) {
        $filePath = $request->file('file')->store('chat_files', 'public');
    }

    $chat->messages()->create([
        'sender_id' => Auth::id(),
        'message'   => $request->message,
        'file_path' => $filePath,
    ]);

    return redirect()->back();
}
public function laporan(Request $request)
{
    $query = Laporan::with(['game', 'customer']);

    if ($request->start) {
        $query->whereDate('created_at', '>=', $request->start);
    }

    if ($request->end) {
        $query->whereDate('created_at', '<=', $request->end);
    }

    $laporan = $query->latest()->get();

    $totalPendapatan = $laporan->sum('harga');

    return view('admin.laporan', compact('laporan', 'totalPendapatan'));
}

    public function exportExcel(Request $request)
    {
        return Excel::download(
            new LaporanPenjualanExport($request->start, $request->end),
            'laporan_penjualan.xlsx'
        );
    }



}
