@extends('layouts.navbarcust')

@section('title', 'Katalog Game')
<style>
.popup-overlay {
  position: fixed;
  display: flex;
  justify-content: center;
  align-items: center;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.85);
  z-index: 9999;
}
.popup-overlay.hidden { display: none; }
.popup-content {
  max-width: 90%; max-height: 80%;
  border-radius: 10px;
  object-fit: contain;
  box-shadow: 0 0 20px rgba(255,255,255,0.2);
}
.popup-close {
  position: absolute; top: 20px; right: 35px;
  color: #fff; font-size: 40px; cursor: pointer;
}
.popup-prev, .popup-next {
  position: absolute; top: 50%;
  color: #fff; background: transparent;
  border: none; font-size: 40px; font-weight: bold;
  transform: translateY(-50%);
  cursor: pointer;
}
.popup-prev:hover, .popup-next:hover, .popup-close:hover {
  color: #0d6efd;
}
.popup-prev { left: 10%; }
.popup-next { right: 10%; }
</style>

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h2 class="fw-bold">Katalog Game Request</h2>
  <span class="text-muted">Game Request Anda 🎮</span>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif


<div class="row g-4">
  @forelse($games as $game)
    <div class="col-md-4">
      <div class="card h-100 shadow-sm border-0">

        {{-- Gambar Game --}}
        @if($game->images->count() > 0)
          <img src="{{ asset('storage/'.$game->images->first()->image_path) }}" 
              class="card-img-top popup-trigger" 
              style="height: 200px; object-fit: cover; cursor:pointer;" 
              alt="{{ $game->title }}"
              data-images='@json($game->images->pluck("image_path"))'>
        @else
          <img src="https://via.placeholder.com/400x200?text=No+Image" 
              class="card-img-top" 
              alt="No Image">
        @endif


        <div class="card-body d-flex flex-column">
          {{-- Judul & Deskripsi --}}
          <h5 class="card-title">{{ $game->title }}</h5>
          
          {{-- --- BAGIAN PROGRESS BAR --- --}}
          <div class="mb-3">
              @if($game->progress_status)
                  @php
                      $percent = 0;
                      if($game->progress_status == 'Riset Gameplay') $percent = 20;
                      elseif($game->progress_status == 'Pembuatan Asset') $percent = 40;
                      elseif($game->progress_status == 'Development') $percent = 60;
                      elseif($game->progress_status == 'Testing') $percent = 80;
                      elseif($game->progress_status == 'Selesai') $percent = 100;
                      
                      $color = ($percent == 100) ? 'bg-success' : 'bg-primary';
                  @endphp
                  
                  <div class="d-flex justify-content-between align-items-center mb-1">
                      <small class="text-muted fw-bold text-uppercase" style="font-size: 0.7rem;">
                          Status: {{ $game->progress_status }}
                      </small>
                      <small class="text-primary fw-bold" style="font-size: 0.7rem;">
                          {{ $game->progress_value }} {{ $game->progress_unit }}
                      </small>
                  </div>
                  <div class="progress" style="height: 8px;">
                      <div class="progress-bar progress-bar-striped progress-bar-animated {{ $color }}" 
                          role="progressbar" 
                          style="width: <?php echo $percent; ?>%">
                      </div>
                  </div>
              @else
                  <div class="alert alert-light p-1 mb-0 border-0" style="font-size: 0.75rem;">
                      <i class="bi bi-hourglass-split"></i> Menunggu update progress...
                  </div>
              @endif
          </div>
          {{-- --- END BAGIAN PROGRESS BAR --- --}}

          <button class="btn btn-sm btn-outline-secondary"
                    data-bs-toggle="modal"
                    data-bs-target="#descModal{{ $game->id }}">
                <i class="bi bi-info-circle"></i> Deskripsi
            </button>

          {{-- Harga & Promo --}}
          @if($game->promo_price)
            <p class="mb-2">
              <span class="text-danger fw-bold">
                Rp {{ number_format($game->promo_price, 0, ',', '.') }}
              </span>
              <span class="text-muted text-decoration-line-through ms-1">
                Rp {{ number_format($game->price, 0, ',', '.') }}
              </span>
            </p>
          @else
            <p class="fw-bold">Rp {{ number_format($game->price, 0, ',', '.') }}</p>
          @endif
          @php
              $chat = $game->chats->where('customer_id', Auth::id())->first();

              $unreadCount = 0;

              if ($chat) {
                  $unreadCount = $chat->messages
                      ->where('sender.role', 'admin')
                      ->where('is_read', 0)
                      ->count();
              }
          @endphp

           <a href="{{ route('customer.chat', $game->id) }}" 
              class="btn btn-outline-primary position-relative" 
              style="margin-bottom: 7px;">

                <i class="bi bi-chat"></i> Chat Admin

                @if($unreadCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ $unreadCount }}
                    </span>
                @endif
            </a>

          
          <div class="mt-auto">
            @php
              $payment = $payments->firstWhere('game_id', $game->id);
            @endphp

            {{-- Jika sudah beli --}}
            @if($payment && $payment->payment_status === 'success')
              <div class="d-grid gap-2">
                @if($game->file_path)
                  <a href="{{ asset('storage/'.$game->file_path) }}" 
                    download="{{ $game->title.'.'.pathinfo($game->file_path, PATHINFO_EXTENSION) }}"
                     target="_blank" 
                     class="btn btn-success">
                    <i class="bi bi-download"></i> Unduh Game
                  </a>
                @else
                  <button class="btn btn-secondary" disabled>File belum tersedia</button>
                @endif
              </div>

            {{-- Jika belum beli --}}
            @else
              <button type="button" 
                      class="btn btn-primary w-100 pay-button " 
                      data-id="{{ $game->id }}">
                <i class="bi bi-cart"></i> Beli Sekarang
              </button>
              
            @endif
          </div>
        </div>
      </div>
    </div>
    <!-- Modal Deskripsi -->
<div class="modal fade" id="descModal{{ $game->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    <b>DESKRIPSI {{ $game->title }}</b>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <p class="text-muted" style="white-space: pre-line;">
                    {{ $game->description ?? 'Tidak ada deskripsi.' }}
                </p>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>
  @empty
    <div class="col-12 text-center text-muted py-5">
      <h5>Belum ada game yang anda request saat ini.</h5>
    </div>
  @endforelse
</div>
{{-- Popup untuk gambar --}}
<div id="imagePopup" class="popup-overlay hidden">
  <span class="popup-close">&times;</span>
  <button class="popup-prev">&#10094;</button>
  <img class="popup-content" id="popupImage" src="">
  <button class="popup-next">&#10095;</button>
</div>

@endsection

@section('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>

<script>
document.querySelectorAll('.pay-button').forEach(button => {
  button.addEventListener('click', function() {
    const gameId = this.getAttribute('data-id');

    fetch(`/midtrans/pay/${gameId}`)
      .then(response => response.json())
      .then(data => {
        if (!data.snap_token) {
          alert('Gagal mendapatkan token pembayaran.');
          return;
        }

        snap.pay(data.snap_token, {
          onSuccess: function(result) {
            // Kirim data sukses ke Laravel
            fetch(`/midtrans/success`, {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
              },
              body: JSON.stringify({
                order_id: result.order_id,
                game_id: gameId,
                amount: result.gross_amount,
                status: 'success'
              })
            })
            .then(res => res.json())
            .then(res => {
              if (res.success) {
                window.location.href = res.redirect_url;
              } else {
                alert('Gagal menyimpan data pembayaran: ' + res.message);
              }
            })
            .catch(err => {
              console.error(err);
              alert('Terjadi kesalahan saat menyimpan data.');
            });
          },
          onPending: function(result) {
            alert('Menunggu pembayaran...');
          },
          onError: function(result) {
            alert('Pembayaran gagal.');
          },
          onClose: function() {
            console.log('Popup ditutup tanpa menyelesaikan transaksi.');
          }
        });
      })
      .catch(error => {
        console.error('Error:', error);
        alert('Gagal menghubungi server Midtrans.');
      });
  });
});
//--------------------------------------------
let currentImages = [];
let currentIndex = 0;

document.querySelectorAll('.popup-trigger').forEach(img => {
  img.addEventListener('click', function() {
    currentImages = JSON.parse(this.dataset.images);
    if (!currentImages || currentImages.length === 0) return;

    currentIndex = 0;
    showImage(currentIndex);
    document.getElementById('imagePopup').classList.remove('hidden');
  });
});

function showImage(index) {
  const popupImg = document.getElementById('popupImage');
  popupImg.src = '/storage/' + currentImages[index];
}

document.querySelector('.popup-close').addEventListener('click', () => {
  document.getElementById('imagePopup').classList.add('hidden');
});

document.querySelector('.popup-next').addEventListener('click', () => {
  currentIndex = (currentIndex + 1) % currentImages.length;
  showImage(currentIndex);
});

document.querySelector('.popup-prev').addEventListener('click', () => {
  currentIndex = (currentIndex - 1 + currentImages.length) % currentImages.length;
  showImage(currentIndex);
});

document.getElementById('imagePopup').addEventListener('click', e => {
  if (e.target === e.currentTarget) {
    e.currentTarget.classList.add('hidden');
  }
});
</script>
@endsection

