@extends('layouts.navbarcust')

@section('content')

<style>
.attachment-img {
    max-width: 100%;
    max-height: 250px;
    border-radius: 10px;
    margin-top: 5px;
    display: block;
}

.file-preview-info {
    display: none; /* Sembunyi secara default */
    font-size: 13px;
    color: #0d6efd;
    margin-top: 8px;
    padding: 5px 10px;
    background: #e7f1ff;
    border-radius: 5px;
}

.chat-message {
    word-wrap: break-word; /* Mencegah teks panjang merusak layout */
}

.chat-box {
    height: 450px;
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
}

.chat-left {
    background-color: #ffffff;
    border: 1px solid #dee2e6;
    border-bottom-left-radius: 5px;
}

.chat-right {
    background-color: grey;
    color: white;
    border-bottom-right-radius: 5px;
}

/* NAMA */
.chat-name {
    font-weight: bold;
    padding-bottom: 6px;
    margin-bottom: 6px;
    border-bottom: 1px solid rgba(0,0,0,0.15);
}

/* PESAN */
.chat-message {
    padding-bottom: 6px;
    margin-bottom: 6px;
    border-bottom: 1px solid rgba(0,0,0,0.1);
}

/* JAM */
.chat-time {
    font-size: 11px;
    text-align: right;
    opacity: 0.7;
}

/* --------------- */
.loading-overlay {
    position: fixed;
    inset: 0;
    background: rgba(13,110,253,0.95);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 99999;
}
.loading-content {
    color: white;
    font-size: 22px;
    font-weight: bold;
}

</style>
<div class="container mt-1">
    <h3 class="mb-4">Chat: {{ $chat->game->title }}</h3>

    <div class="card shadow-sm border-0" style="height: 600px;">
        <div class="card-body chat-box" id="chatBox">
            @foreach($chat->messages as $msg)
                @php $isLeft = $msg->sender_id == 3; @endphp
                <div class="d-flex mb-3 {{ $isLeft ? 'justify-content-start' : 'justify-content-end' }}">
                    <div class="chat-bubble {{ $isLeft ? 'chat-left' : 'chat-right' }}">
                        <div class="chat-name">{{ $msg->sender->name }}</div>
                        <div class="chat-message">
                            @if($msg->message)
                                <div class="mb-1">{{ $msg->message }}</div>
                            @endif

                            @if($msg->file_path)
                                @php
                                    $extension = pathinfo($msg->file_path, PATHINFO_EXTENSION);
                                    $isImage = in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                @endphp
                                <div class="attachment-area mt-2">
                                    @if($isImage)
                                        <a href="{{ asset('storage/' . $msg->file_path) }}" target="_blank">
                                            <img src="{{ asset('storage/' . $msg->file_path) }}" class="attachment-img border">
                                        </a>
                                    @else
                                        <a href="{{ asset('storage/' . $msg->file_path) }}" target="_blank" class="btn btn-sm btn-light text-dark border">
                                            📄 Download {{ strtoupper($extension) }}
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                        <div class="chat-time">{{ $msg->created_at->format('H:i') }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <form id="chatForm" action="{{ route('customer.chat.send', $chat->id) }}" method="POST" enctype="multipart/form-data" class="mt-3">
        @csrf
        <div class="input-group shadow-sm">
            <button type="button" class="btn btn-outline-secondary" onclick="document.getElementById('fileInput').click()" title="Lampirkan File">
                📎
            </button>
            <input type="file" name="file" id="fileInput" class="d-none" onchange="handleFileSelect()">

            <input type="text" name="message" id="messageInput" class="form-control p-3" placeholder="Tulis pesan atau kirim file...">

            <button type="submit" class="btn btn-primary px-4">Kirim</button>
        </div>
        
        <div id="fileInfo" class="file-preview-info">
            <strong>File terpilih:</strong> <span id="fileName"></span> 
            <button type="button" class="btn btn-sm btn-link text-danger p-0 ms-2" onclick="cancelFile()">Batal</button>
        </div>
    </form>
</div>

<div id="loadingOverlay" class="loading-overlay" style="display:none;">
    <div class="loading-content text-center">
        <div class="spinner-border text-light mb-3"></div>
        <div>Mengirim... (Maks 5MB)</div>
    </div>
</div>
@endsection
@section('scripts')
<script>
    const fileInput = document.getElementById('fileInput');
    const fileInfo = document.getElementById('fileInfo');
    const fileNameDisplay = document.getElementById('fileName');
    const messageInput = document.getElementById('messageInput');
    const chatBox = document.getElementById('chatBox');
    const form = document.getElementById("chatForm");
    const overlay = document.getElementById("loadingOverlay");

    // 1. Preview File
    function handleFileSelect() {
        if (fileInput.files.length > 0) {
            const file = fileInput.files[0];
            if (file.size > 5 * 1024 * 1024) {
                alert("File terlalu besar! Maksimal 5MB.");
                cancelFile();
                return;
            }
            fileNameDisplay.innerText = file.name;
            fileInfo.style.display = "block";
        }
    }

    function cancelFile() {
        fileInput.value = "";
        fileInfo.style.display = "none";
    }

    // 2. Scroll ke bawah
    function scrollToBottom() {
        if (chatBox) chatBox.scrollTop = chatBox.scrollHeight;
    }

    document.addEventListener("DOMContentLoaded", function () {
        scrollToBottom();

        // Ambil draft pesan jika ada
        const savedDraft = sessionStorage.getItem("chatDraft");
        if (savedDraft) messageInput.value = savedDraft;

        // Simpan draft saat mengetik
        messageInput.addEventListener("input", function () {
            sessionStorage.setItem("chatDraft", messageInput.value);
        });

        // Submit Form
        form.addEventListener("submit", function (e) {
            const hasMessage = messageInput.value.trim() !== "";
            const hasFile = fileInput.files.length > 0;

            if (!hasMessage && !hasFile) {
                e.preventDefault();
                alert("Tulis pesan atau pilih file terlebih dahulu.");
                return;
            }

            // Aktifkan loading
            overlay.style.display = "flex";
            sessionStorage.removeItem("chatDraft");
            sessionStorage.setItem("chatLoading", "true");
        });

        // Handle post-submit (hilangkan overlay setelah redirect)
        if (sessionStorage.getItem("chatLoading") === "true") {
            sessionStorage.removeItem("chatLoading");
            // Overlay akan otomatis hilang saat page reload, 
            // tapi kita pastikan posisi scroll di bawah.
            setTimeout(scrollToBottom, 100);
        }

        // 3. Auto Reload (30 detik)
        setTimeout(function () {
            if (messageInput.value.trim() === "" && fileInput.files.length === 0) {
                window.location.reload();
            }
        }, 30000);
    });

    // Pastikan scroll saat gambar selesai dimuat
    window.addEventListener("load", scrollToBottom);
</script>
@endsection





