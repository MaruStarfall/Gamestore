@extends('layouts.navbarcust')

@section('content')
<div class="container py-4">
    <h3 class="mb-4">Chat Anda</h3>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th width="5%">#</th>
                    <th width="15%">Gambar Game</th>
                    <th>Judul Game</th>
                    <th width="20%">Status Pesan</th>
                    <th width="15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($chats as $chat)
                    @php
                        // Menghitung jumlah pesan dari admin yang belum dibaca oleh user ini
                        $unreadCount = $chat->messages
                            ->where('is_read', 0)
                            ->filter(function($msg) {
                                // Pastikan pengirimnya memiliki role admin
                                return optional($msg->sender)->role === 'admin';
                            })
                            ->count();
                    @endphp
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="text-center">
                            @if($chat->game->images && $chat->game->images->count() > 0)
                                <img src="{{ asset('storage/'.$chat->game->images->first()->image_path) }}" 
                                     alt="Game Image" 
                                     class="img-thumbnail" 
                                     style="width: 70px; height: 70px; object-fit: cover;">
                            @else
                                <div class="bg-light text-muted d-flex align-items-center justify-content-center" 
                                     style="width: 70px; height: 70px; font-size: 10px;">
                                    Tidak ada gambar
                                </div>
                            @endif
                        </td>
                        <td>
                            <span class="fw-bold text-dark">{{ $chat->game->title }}</span>
                        </td>
                        <td>
                            @if($unreadCount > 0)
                                <span class="badge bg-danger">
                                    <i class="bi bi-envelope-fill me-1"></i> {{ $unreadCount }} Pesan Baru
                                </span>
                            @else
                                <span class="badge bg-secondary opacity-75">
                                    Tidak ada pesan baru
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('customer.chat.detail', $chat->id) }}" 
                               class="btn btn-primary btn-sm position-relative">
                                <i class="bi bi-chat-dots me-1"></i> Lihat Chat
                                
                                {{-- Badge titik merah kecil di pojok tombol jika ada pesan unread --}}
                                @if($unreadCount > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle p-2 bg-danger border border-light rounded-circle">
                                        <span class="visually-hidden">New alerts</span>
                                    </span>
                                @endif
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-chat-left-dots" style="font-size: 3rem;"></i>
                            <p class="mt-2">Belum ada riwayat chat.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection