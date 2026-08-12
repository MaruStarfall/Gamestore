<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use App\Models\RequestGame;
use App\Models\RequestLock;
use Illuminate\Support\Facades\Auth;

class AdminRequestController extends Controller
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
        $requests = RequestGame::with('customer')->latest()->get();
        return view('admin.storagerequest', compact('requests'));
    }

    public function updateStatus($id, $status)
    {
        $this->checkAdmin();
        $requestGame = RequestGame::findOrFail($id);

        if (!in_array($status, ['accepted', 'declined'])) {
            return back()->with('error', 'Status tidak valid.');
        }

        $requestGame->update(['status' => $status]);
        return redirect()->route('admin.storagerequest')
            ->with('success', 'Status berhasil diperbarui!');
    }

    public function uploadRequestView()
    {
        $this->checkAdmin();
        $acceptedRequests = RequestGame::with('customer')
            ->where('status', 'accepted')
            ->latest()
            ->get();

        return view('admin.uploadrequest', compact('acceptedRequests'));
    }

    public function uploadGame(Request $request, $id)
    {
        $this->checkAdmin();

        $requestGame = RequestGame::findOrFail($id);

        $request->validate([
            'price' => 'required|numeric|min:0',
            'promo_price' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|max:2048', // max 2MB
            'game_file' => 'nullable|file|max:10485760', // max 10GB
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('games', 'public');
        }

        $gameFilePath = null;
        if ($request->hasFile('game_file')) {
            $gameFilePath = $request->file('game_file')->store('games_files', 'public');
        }

        // Buat game baru
        $game = Game::create([
            'title' => $requestGame->title,
            'description' => $requestGame->storyline,
            'price' => $request->price,
            'promo_price' => $request->promo_price,
            'is_custom' => 1,
            'customer_id' => $requestGame->customer_id,
            'status' => 'publish',
            'file_path' => $gameFilePath,
        ]);

        // Simpan gambar
        if ($imagePath) {
            $game->images()->create(['image_path' => $imagePath]);
        }

        return redirect()->route('admin.uploadrequest')
            ->with('success', 'Game berhasil di-upload dari request customer!');
    }

//     public function lockForm(Request $request, $requestId)
// {
//     $this->checkAdmin();

//     $acceptedRequests = RequestGame::with(['customer', 'lock'])
//                     ->where('status', 'accepted')
//                     ->latest()
//                     ->get();


//     $lock = RequestLock::firstOrCreate(
//         ['request_id' => $requestId],
//         ['locked' => true]
//     );

//     return response()->json([
//         'success' => true,
//         'message' => 'Form berhasil dikunci.'
//     ]);
// }
public function lockForm($requestId)
{
    $lock = RequestLock::firstOrCreate(
        ['request_id' => $requestId],
        ['locked' => 0]
    );

    $lock->locked = !$lock->locked;
    $lock->save();

    return response()->json([
        'success' => true,
        'locked' => $lock->locked
    ]);
}


}
