<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;
use App\Models\Game;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MidtransController extends Controller
{
    public function __construct()
    {
        // Set konfigurasi midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    public function createTransaction($game_id)
    {
        $game = Game::findOrFail($game_id);
        $user = Auth::user();

        $params = [
            'transaction_details' => [
                'order_id' => 'ORDER-' . uniqid(),
                'gross_amount' => $game->promo_price ?? $game->price,
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email' => $user->email,
            ],
            'item_details' => [
                [
                    'id' => $game->id,
                    'price' => $game->promo_price ?? $game->price,
                    'quantity' => 1,
                    'name' => $game->title,
                ],
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        return response()->json(['snap_token' => $snapToken]);
    }

    public function callback(Request $request)
    {
        $serverKey = config('midtrans.server_key');
        $hashed = hash("sha512", $request->order_id.$request->status_code.$request->gross_amount.$serverKey);

        if ($hashed == $request->signature_key && $request->transaction_status === 'settlement') {
            $payment = Payment::updateOrCreate(
                ['transaction_id' => $request->order_id],
                [
                    'customer_id' => Auth::id(),
                    'game_id' => $request->game_id ?? null,
                    'amount' => $request->gross_amount,
                    'payment_status' => 'success',
                    'payment_date' => now(),
                ]
            );
        }

        return response()->json(['status' => 'success']);
    }

    public function storeSuccess(Request $request)
{
    try {
        $data = $request->validate([
            'order_id' => 'required|string',
            'game_id' => 'required|integer',
            'amount' => 'required|numeric',
            'status' => 'required|string',
        ]);

        $user = Auth::user();
        $game = Game::findOrFail($data['game_id']);

        // Simpan ke tabel payments
        $payment = Payment::create([
            'customer_id'     => $user->id,
            'game_id'         => $data['game_id'],
            'amount'          => $data['amount'],
            'payment_status'  => $data['status'],
            'transaction_id'  => $data['order_id'],
            'payment_date'    => now(),
        ]);

        // Simpan ke tabel laporan (jika kamu punya model Laporan)
        DB::table('laporans')->insert([
            'game_id' => $data['game_id'],
            'customer_id' => $user->id,
            'harga' => $data['amount'],
            'is_custom' => $game->is_custom,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'redirect_url' => route('payment.success.view'),
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
        ]);
    }
}

}
