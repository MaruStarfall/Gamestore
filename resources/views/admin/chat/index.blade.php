@extends('layouts.navbar')

@section('title', 'Daftar Chat')

@section('content')
<div class="container-fluid mt-4">
    <h3 class="mb-4">Daftar Chat</h3>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>#</th>
                    <th>Gambar Game</th>
                    <th>Judul Game</th>
                    <th>Customer</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($chats as $chat)
                @php
                    // Cek apakah ada pesan dari customer yang belum dibaca
                    $hasUnread = $chat->messages
                                      ->where('sender_id', $chat->customer_id)
                                      ->where('is_read', 0)
                                      ->count() > 0;
                @endphp
                <tr class="{{ $hasUnread ? 'table-primary' : '' }}">
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">
                        @if($chat->game->images->count() > 0)
                            <img src="{{ asset('storage/'.$chat->game->images->first()->image_path) }}" width="60" class="rounded border">
                        @else
                            <span class="text-muted">Tidak ada</span>
                        @endif
                    </td>
                    <td>{{ $chat->game->title }}</td>
                    <td>{{ $chat->customer->name }}</td>
                    <td class="text-center">
                        <a href="{{ route('admin.chat.detail', $chat->id) }}" class="btn btn-primary btn-sm">
                            Lihat Chat
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-3">Belum ada chat</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
