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

.star-rating {
  direction: rtl;
  font-size: 2rem;
  display: inline-flex;
  gap: 5px;
  cursor: pointer;
}

.star-rating input {
  display: none;
}

.star-rating label {
  color: #ccc;
}

.star-rating input:checked ~ label,
.star-rating label:hover,
.star-rating label:hover ~ label {
  color: gold;
}

</style>

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h2 class="fw-bold">Katalog Game</h2>
  <span class="text-muted">Temukan dan beli game favoritmu 🎮</span>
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
            <div class="d-flex justify-content-between align-items-center mb-2">

            {{-- Judul Game --}}
            <h5 class="card-title mb-0">{{ $game->title }}</h5>

            {{-- Total Rating + Rata-rata --}}
            @php
                $avg = round($game->ratings->avg('rating'), 1);
                $count = $game->ratings->count();
            @endphp

            @if($count > 0)
                <div class="text-end small">
                    <span class="text-warning fw-bold">⭐ {{ $avg }}</span>
                    <br>
                    <span class="text-muted">({{ $count }} rating)</span>
                </div>
            @else
                <div class="text-end small text-muted">
                    ⭐ Belum ada rating
                </div>
            @endif
        </div>
        <!-- Review -->
            @if($count > 0)
                <button class="btn btn-sm btn-outline-primary mb-3"
                        data-bs-toggle="modal"
                        data-bs-target="#reviewModal{{ $game->id }}">
                    Lihat Review
                </button>
            @endif
            <!-- Modal Review -->
<div class="modal fade" id="reviewModal{{ $game->id }}" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Review untuk: <b>{{ $game->title }}</b></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        
        @forelse($game->ratings as $rate)
            <div class="border rounded p-3 mb-3">

                {{-- Nama User --}}
                <strong>{{ $rate->user->name ?? 'Customer' }}</strong>

                {{-- Rating --}}
                <span class="text-warning"> ({{ $rate->rating }} ★)</span>

                <p class="mt-2 mb-0">
                   {{ $rate->review ?? 'Tidak ada review.' }}
                </p>

            </div>
        @empty
            <p class="text-muted text-center">Belum ada review.</p>
        @endforelse

      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>

    </div>
  </div>
</div>

        

          <!-- Tombol Deskripsi -->
        <button class="btn btn-sm btn-outline-secondary mb-3" 
                data-bs-toggle="modal" 
                data-bs-target="#descModal{{ $game->id }}">
            Deskripsi
        </button>

        <!-- Modal Deskripsi -->
        <div class="modal fade" id="descModal{{ $game->id }}" tabindex="-1">
          <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">

              <div class="modal-header">
                <h5 class="modal-title"><b>DESKRIPSI </b><b>{{ $game->title }}</b></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>

              <div class="modal-body">
                <p class="text-muted" style="white-space: pre-line;">
                    {{ $game->description ?? 'Tidak ada deskripsi.' }}
                </p>
              </div>

              <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
              </div>

            </div>
          </div>
        </div>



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

          <div class="mt-auto">
            @php
              $payment = $payments->firstWhere('game_id', $game->id);
            @endphp

           {{-- Jika sudah beli --}}
                @if($payment && $payment->payment_status === 'success')
                    <div class="d-grid gap-2">

                        {{-- DOWNLOAD --}}
                        @if($game->file_path)
                            <a href="{{ asset('storage/'.$game->file_path) }}" 
                              target="_blank" 
                              class="btn btn-success">
                              <i class="bi bi-download"></i> Unduh Game
                            </a>
                        @else
                            <button class="btn btn-secondary" disabled>File belum tersedia</button>
                        @endif

                        {{-- CHAT ADMIN --}}
                        <a href="{{ route('customer.chat', $game->id) }}" class="btn btn-outline-primary">
                            <i class="bi bi-chat"></i> Chat Admin
                        </a>

                        {{-- ======================= --}}
                        {{-- RATING FORM --}}
                        {{-- ======================= --}}
                        @php
                            $existingRating = $game->ratings->where('customer_id', auth()->id())->first();
                        @endphp

                        @if(!$existingRating)
                            <form action="{{ route('game.rating.store', $game->id) }}" method="POST" class="mt-3">
                                @csrf

                                <label class="fw-bold">Beri Rating:</label>

                                <div class="star-rating mb-2">
                                    @for($i = 5; $i >= 1; $i--)
                                        <input type="radio" id="star{{ $i }}-{{ $game->id }}" 
                                              name="rating" value="{{ $i }}">
                                        <label for="star{{ $i }}-{{ $game->id }}">★</label>
                                    @endfor
                                </div>

                                <textarea name="review" class="form-control mb-2"
                                          placeholder="Tulis ulasan (opsional)"></textarea>

                                <button type="submit" class="btn btn-warning w-100">
                                    Kirim Rating ⭐
                                </button>
                            </form>
                        @else
                            <p class="text-center text-success mt-3">
                                ⭐ Anda sudah memberi rating: <strong>{{ $existingRating->rating }}/5</strong>
                            </p>
                        @endif

                    </div>

                {{-- Jika belum beli --}}
                @else
                    <button type="button" 
                            class="btn btn-primary w-100 pay-button" 
                            data-id="{{ $game->id }}">
                        <i class="bi bi-cart"></i> Beli Sekarang
                    </button>
                @endif

          </div>
        </div>
      </div>
    </div>
  @empty
    <div class="col-12 text-center text-muted py-5">
      <h5>Belum ada game yang tersedia saat ini.</h5>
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

