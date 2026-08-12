<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Game;
use App\Models\Payment;

class HomeController extends Controller
{
    public function index()
    {
        // Jika user sudah login → arahkan sesuai role
        if (Auth::check()) {
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if (Auth::user()->role === 'customer') {
                return redirect()->route('customer.katalog');
            }
        }

        // Jika belum login → tampilkan halaman welcome + game publish
        $games = Game::with('images')
                    ->where('status', 'publish')
                    ->where('is_custom', false) // opsional, kalau mau ikuti pola katalog
                    ->latest()
                    ->get();

        return view('welcome', compact('games'));
    }
}
