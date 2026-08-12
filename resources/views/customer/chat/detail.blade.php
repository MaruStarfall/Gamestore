@extends('layouts.navbarcust')

@section('content')

<style>
    /* Layout Chat */
    .chat-box {
        height: 500px; /* Sedikit lebih tinggi agar nyaman */
        overflow-y: auto;
        background: #f8f9fa;
        padding: 20px;
        border-radius: 15px;
        border: 1px solid #dee2e6;
    }

    .chat-bubble {
        max-width: 70%;
        padding: 12px 15px;
        border-radius: 15px;
        font-size: 14px;
        display: flex;
        flex-direction: column;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    /* Bubble Kiri (Lawan Bicara) */
    .chat-left {
        background-color: #ffffff;
        border: 1px solid #dee2e6;
        border-bottom-left-radius: 2px;
    }

    /* Bubble Kanan (User/Anda) */
    .chat-right {
        background-color: #6c757d; /* Warna abu-abu sesuai permintaan kode kedua */
        color: white;
        border-bottom-right-radius: 2px;
    }

    .chat-name {
        font-weight: bold;
        padding-bottom: 4px;
        margin-bottom: 4px;
        border-bottom: 1px solid rgba(0,0,0,0.1);
        font-size: 12px;
    }

    .chat-message {
        padding-bottom: 4px;
        word-wrap: break-word;
    }

    .chat-time {
        font-size: 10px;
        text-align: right;
        opacity: 0.7;
        margin-top: 4px;
    }

    /* Overlay Loading */
    .loading-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        backdrop-filter: blur(2px);
    }
    .loading-content {
        background: white;
        padding: 20px 40px;
        border-radius: 10px;
        text-align: center;
    }
</style>

<div class="container mt-4">
    <h3 class="mb-4">Chat: {{ $chat->game->title }}</h3>

    <div class="card shadow-sm border-0">
        <div class="card-body chat-box" id="chatBox">
            @foreach($chat->messages as $msg)
                @php
                    /* Logika penentuan posisi: Sesuaikan ID ini dengan logic auth Anda */
                    $isLeft = $msg->sender_id != auth()->id(); 
                @endphp

                <div class="d-flex mb-3 {{ $isLeft ? 'justify-content-start' : 'justify-content-end' }}">
                    <div class="chat-bubble {{ $isLeft ? 'chat-left' : 'chat-right' }}">
                        <div class="chat-name">{{ $msg->sender->name }}</div>
                        <div class="chat-message">{{ $msg->message }}</div>
                        <div class="chat-time">{{ $msg->created_at->format('H:i') }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Form Input -->
    <form id="chatForm" action="{{ route('customer.chat.send', $chat->id) }}" method="POST" class="mt-3">
        @csrf
        <div class="input-group shadow-sm">
            <input type="text" 
                   name="message" 
                   id="messageInput"
                   class="form-control p-3"
                   placeholder="Tulis pesan..."
                   autocomplete="off"
                   required>
            <button type="submit" class="btn btn-primary px-4" id="btnKirim">
                Kirim
            </button>
        </div>
    </form>
</div>

<!-- Overlay Loading -->
<div id="loadingOverlay" class="loading-overlay" style="display:none;">
    <div class="loading-content">
        <div class="spinner-border text-primary mb-2"></div>
        <div class="fw-bold">Mengirim...</div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const chatBox = document.getElementById("chatBox");
        const messageInput = document.getElementById("messageInput");
        const chatForm = document.getElementById("chatForm");
        const overlay = document.getElementById("loadingOverlay");

        // 1. Fungsi Scroll ke paling bawah
        const scrollToBottom = () => {
            chatBox.scrollTop = chatBox.scrollHeight;
        };
        scrollToBottom();

        // 2. Handle Draft Pesan (sessionStorage)
        const savedDraft = sessionStorage.getItem("chatDraft_{{ $chat->id }}");
        if (savedDraft) {
            messageInput.value = savedDraft;
        }

        messageInput.addEventListener("input", function() {
            sessionStorage.setItem("chatDraft_{{ $chat->id }}", messageInput.value);
        });

        // 3. Handle Submit Form
        chatForm.addEventListener("submit", function() {
            // Hapus draft dan tampilkan loading
            sessionStorage.removeItem("chatDraft_{{ $chat->id }}");
            overlay.style.display = "flex";
            
            // Opsional: Disable tombol kirim agar tidak double click
            document.getElementById("btnKirim").disabled = true;
        });

        // 4. Auto Reload (hanya jika user tidak sedang mengetik)
        setInterval(function() {
            if (messageInput.value.trim() === "") {
                window.location.reload();
            }
        }, 20000); // 30 detik
    });

    // Pastikan scroll setelah semua gambar/aset load
    window.onload = scrollToBottom;
</script>
@endsection