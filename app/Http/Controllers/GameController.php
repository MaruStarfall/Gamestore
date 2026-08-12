<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\GameImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class GameController extends Controller
{
    private function checkAdmin()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak');
        }
    }

    public function index()
{
    $this->checkAdmin();

    $games = Game::with(['images', 'requestByCustomer', 'payments'])
                 ->where('is_custom', 0)
                 ->latest()
                 ->get();
    

    return view('admin.games.index', compact('games'));
}


    public function create()
    {
        $this->checkAdmin();
        return view('admin.games.create');
    }

    public function store(Request $request)
{
    $this->checkAdmin();

    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'promo_price' => 'nullable|numeric|min:0',
        'status' => 'required|in:publish,private',
        'file_path' => 'nullable|mimes:zip,rar,txt|max:10485760', // max 10gb
        'images.*' => 'nullable|image|max:2048',
    ]);

    // Upload file utama
    $filePath = null;
    if ($request->hasFile('file_path')) {
        $filePath = $request->file('file_path')->store('game_files', 'public');
    }

    $game = Game::create([
        'title' => $validated['title'],
        'description' => $validated['description'] ?? null,
        'price' => $validated['price'],
        'promo_price' => $validated['promo_price'] ?? null,
        'status' => $validated['status'],
        'file_path' => $filePath,
        'is_custom' => false,
        'customer_id' => null,
    ]);

    // Upload gambar
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {
            $path = $image->store('game_images', 'public');
            GameImage::create([
                'game_id' => $game->id,
                'image_path' => $path,
            ]);
        }
    }

    return redirect()->route('admin.games.index')->with('success', 'Game berhasil ditambahkan.');
}


    public function edit($id)
    {
        $this->checkAdmin();
        $game = Game::with('images')->findOrFail($id);
        return view('admin.games.edit', compact('game'));
    }

    public function update(Request $request, $id)
{
    $this->checkAdmin();

    $validated = $request->validate([
        'title'           => 'required|string|max:255',
        'description'     => 'nullable|string',
        'price'           => 'required|numeric|min:0',
        'promo_price'     => 'nullable|numeric|min:0',
        'status'          => 'required|in:publish,private',
        'file_path'       => 'nullable|mimes:zip,rar,txt|max:51200',
        'images.*'        => 'nullable|image|max:2048',
        // Tambahkan validasi untuk kolom progress baru
        'progress_status' => 'nullable|in:Riset Gameplay,Pembuatan Asset,Development,Testing,Selesai',
        'progress_value'  => 'nullable|integer',
        'progress_unit'   => 'nullable|in:Hari,Minggu',
    ]);

    $game = Game::findOrFail($id);

    // Upload file baru jika ada
    if ($request->hasFile('file_path')) {
        if ($game->file_path && Storage::disk('public')->exists($game->file_path)) {
            Storage::disk('public')->delete($game->file_path);
        }
        $game->file_path = $request->file('file_path')->store('game_files', 'public');
    }

    // Update data utama dan progress
    $game->update([
        'title'           => $validated['title'],
        'description'     => $validated['description'] ?? null,
        'price'           => $validated['price'],
        'promo_price'     => $validated['promo_price'] ?? null,
        'status'          => $validated['status'],
        'progress_status' => $request->progress_status,
        'progress_value'  => $request->progress_value,
        'progress_unit'   => $request->progress_unit,
    ]);

    // Upload gambar tambahan
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {
            $path = $image->store('game_images', 'public');
            GameImage::create([
                'game_id'    => $game->id,
                'image_path' => $path,
            ]);
        }
    }

    // Redirect cerdas: jika game custom, kembali ke indexrequest. Jika reguler, kembali ke index.
    if ($game->is_custom) {
        return redirect()->route('admin.games.indexrequest')->with('success', 'Progress game custom berhasil diperbarui.');
    }

    return redirect()->route('admin.games.index')->with('success', 'Game berhasil diperbarui.');
}

    public function destroy($id)
    {
        $this->checkAdmin();
        $game = Game::findOrFail($id);
        $game->delete();
        return back()->with('success', 'Game berhasil dihapus.');
    }

    public function indexrequest()
{
    $this->checkAdmin();
    

    // Ambil hanya game yang hasil request customer (is_custom = 1)
    $games = Game::with(['images', 'requestByCustomer', 'payments'])
                 ->where('is_custom', 1)
                 ->latest()
                 ->get();

    return view('admin.games.indexrequest', compact('games'));
}

public function openChat($gameId)
{
    $this->checkAdmin();

    $game = Game::with('requestByCustomer')->findOrFail($gameId);

    if (!$game->requestByCustomer) {
        return back()->with('error', 'Game tidak memiliki customer.');
    }

    $customerId = $game->requestByCustomer->id;

    $chat = Chat::firstOrCreate([
        'game_id' => $game->id,
        'customer_id' => $customerId
    ]);

    return redirect()->route('admin.chat.detail', $chat->id);
}

}
