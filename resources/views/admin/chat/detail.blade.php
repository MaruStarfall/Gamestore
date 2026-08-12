@extends('layouts.navbar')

@section('content')

<style>
/* Style Gelembung Chat */
.chat-bubble {
    max-width: 70%;
    padding: 12px 15px;
    border-radius: 15px;
    font-size: 14px;
    display: flex;
    flex-direction: column;
}

.admin-bubble {
    background: #e7f1ff;
    border: 1px solid #0d6efd;
    border-bottom-right-radius: 5px;
}

.customer-bubble {
    background: #ffffff;
    border: 1px solid #dee2e6;
    border-bottom-left-radius: 5px;
}

/* Style File & Gambar */
.attachment-img {
    max-width: 100%;
    max-height: 250px;
    border-radius: 10px;
    margin-top: 5px;
    display: block;
}

.file-preview-info {
    display: none;
    font-size: 13px;
    color: #198754; /* Warna hijau sukses untuk admin */
    margin-top: 8px;
    padding: 5px 10px;
    background: #e8f5e9;
    border-radius: 5px;
}
</style>

<div class="container mt-4">
    <h3 class="mb-4">
        Chat: {{ $chat->game->title }} - {{ $chat->customer->name }}
    </h3>

    <div class="card shadow-sm border-0">
        <div class="card-body" id="chatBox" style="height: 450px; overflow-y: auto; background: #f8f9fa;">

            @foreach($chat->messages as $msg)
                @php
                    // Pastikan pengecekan sender_id sesuai dengan Auth admin
                    $isAdmin = $msg->sender_id == Auth::id();
                @endphp

                <div class="d-flex mb-3 {{ $isAdmin ? 'justify-content-end' : 'justify-content-start' }}">
                    <div class="chat-bubble {{ $isAdmin ? 'admin-bubble' : 'customer-bubble' }}">
                        
                        <div class="fw-bold mb-1" style="font-size: 12px;">
                            {{ $msg->sender->name }}
                        </div>

                        <div class="chat-content">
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

                        <div class="text-muted mt-2" style="font-size: 10px; text-align:right;">
                            {{ $msg->created_at->format('H:i, d M Y') }}
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>

    <form id="adminChatForm" action="{{ route('admin.chat.send', $chat->id) }}" method="POST" enctype="multipart/form-data" class="mt-3">
        @csrf
        <div class="input-group shadow-sm">
            <button type="button" class="btn btn-outline-secondary" onclick="document.getElementById('fileInputAdmin').click()">
                📎
            </button>
            <input type="file" name="file" id="fileInputAdmin" class="d-none" onchange="handleFileSelectAdmin()">

            <input type="text"
                   name="message"
                   id="adminMessageInput"
                   class="form-control p-3"
                   placeholder="Tulis balasan..."
                   autocomplete="off">

            <button type="submit" class="btn btn-success px-4">
                Kirim
            </button>
        </div>

        <div id="fileInfoAdmin" class="file-preview-info">
            <strong>File terpilih:</strong> <span id="fileNameAdmin"></span> 
            <button type="button" class="btn btn-sm btn-link text-danger p-0 ms-2" onclick="cancelFileAdmin()">Batal</button>
        </div>
    </form>
</div>

@endsection

@section('scripts')
<script>
    const fileInput = document.getElementById('fileInputAdmin');
    const fileInfo = document.getElementById('fileInfoAdmin');
    const fileNameDisplay = document.getElementById('fileNameAdmin');
    const messageInput = document.getElementById('adminMessageInput');
    const chatBox = document.getElementById('chatBox');
    const form = document.getElementById("adminChatForm");

    // 1. Preview File
    function handleFileSelectAdmin() {
        if (fileInput.files.length > 0) {
            const file = fileInput.files[0];
            if (file.size > 5 * 1024 * 1024) {
                alert("File terlalu besar! Maksimal 5MB.");
                cancelFileAdmin();
                return;
            }
            fileNameDisplay.innerText = file.name;
            fileInfo.style.display = "block";
        }
    }

    function cancelFileAdmin() {
        fileInput.value = "";
        fileInfo.style.display = "none";
    }

    // 2. Scroll ke bawah
    function scrollToBottom() {
        if (chatBox) chatBox.scrollTop = chatBox.scrollHeight;
    }

    window.addEventListener("load", function () {
        setTimeout(scrollToBottom, 100);

        // Draft Pesan
        const savedDraft = localStorage.getItem("draftAdmin_{{ $chat->id }}");
        if (savedDraft) messageInput.value = savedDraft;

        messageInput.addEventListener("input", function () {
            localStorage.setItem("draftAdmin_{{ $chat->id }}", messageInput.value);
        });

        // Submit
        form.addEventListener("submit", function (e) {
            const hasMsg = messageInput.value.trim() !== "";
            const hasFile = fileInput.files.length > 0;

            if (!hasMsg && !hasFile) {
                e.preventDefault();
                alert("Harap isi pesan atau pilih file.");
                return;
            }
            localStorage.removeItem("draftAdmin_{{ $chat->id }}");
        });

        // 3. Auto Reload (20 detik) jika tidak sedang mengetik
        setTimeout(function () {
            if (messageInput.value.trim() === "" && fileInput.files.length === 0) {
                window.location.reload();
            }
        }, 20000);
    });
</script>
@endsection