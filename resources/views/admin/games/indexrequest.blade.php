@extends('layouts.navbar')

@section('title', 'Katalog Game')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h2 class="fw-bold">Katalog Game</h2>
  <a href="{{ route('admin.games.create') }}" class="btn btn-primary">+ Tambah Game</a>
</div>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row mb-3">
  <div class="col-md-6 position-relative">
    <input type="text"
           id="searchInput"
           class="form-control"
           placeholder="Cari judul game atau customer..."
           autocomplete="off">

    <div id="searchSuggestions"
         class="list-group position-absolute w-100"
         style="z-index:1000; display:none;">
    </div>
  </div>
</div>


<table class="table table-striped align-middle table-bordered">
  <thead class="table-dark text-center">
    <tr>
      <th>#</th>
      <th>Judul</th>
      <th>Harga</th>
      <th>Promo</th>
      <th>Status</th>
      <th>Custom</th>
      <th>Customer</th>
      <th>Pembayaran</th>
      <th>Progress</th>
      <th>File</th>
      <th>Gambar</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    @forelse($games as $game)
    <tr
  data-title="{{ strtolower($game->title) }}"
  data-customer="{{ strtolower(optional($game->requestByCustomer)->name ?? '') }}"
>

      <td class="text-center">{{ $loop->iteration }}</td>
      <td>{{ $game->title }}</td>
      <td>Rp {{ number_format($game->price, 0, ',', '.') }}</td>
      <td class="text-center">
        @if($game->promo_price)
          <span class="text-success fw-bold">Rp {{ number_format($game->promo_price, 0, ',', '.') }}</span>
        @else
          <span class="text-muted">-</span>
        @endif
      </td>
      <td class="text-center">
        <span class="badge bg-{{ $game->status === 'publish' ? 'success' : 'secondary' }}">
          {{ ucfirst($game->status) }}
        </span>
      </td>
      <td class="text-center">{{ $game->is_custom ? 'Ya' : 'Tidak' }}</td>

      {{-- Customer --}}
      <td class="text-center">
        @if($game->is_custom)
          {{ $game->requestByCustomer ? $game->requestByCustomer->name : '-' }}
        @else
          <span class="text-muted">-</span>
        @endif
      </td>

      {{-- Status Pembayaran --}}
      <td class="text-center">
        @if($game->is_custom)
          @php
            $payment = $game->payments()->where('payment_status', 'success')->first();
          @endphp
          @if($payment)
            <span class="text-success">&#10003;</span> {{-- centang --}}
          @else
            <span class="text-danger">&#10007;</span> {{-- silang --}}
          @endif
        @else
          <span class="text-muted">-</span>
        @endif
      </td>

      <!-- progress -->
       <td>
    @if($game->progress_status)
        <div class="text-center">
            <small class="fw-bold text-uppercase d-block mb-1">
                {{ $game->progress_status }}
            </small>

            <div class="progress" style="height: 10px; width: 100px; margin: 0 auto;">
                @php
                    $p = 0;
                    if($game->progress_status == 'pembuatan asset') $p = 20;
                    elseif($game->progress_status == 'pengkodingan') $p = 40;
                    elseif($game->progress_status == 'pengembangan') $p = 60;
                    elseif($game->progress_status == 'testing') $p = 80;
                    elseif($game->progress_status == 'selesai') $p = 100;
                @endphp
                <div class="progress-bar {{ $p == 100 ? 'bg-success' : 'bg-primary' }}" 
                     role="progressbar" 
                     style="width: <?php echo $p; ?>%">
                </div>
            </div>

            <small class="text-muted d-block mt-1">
                {{ $game->progress_value }} {{ $game->progress_unit }}
            </small>
        </div>
    @else
        <span class="text-muted">-</span>
    @endif
</td>


      <td class="text-center">
        @if($game->file_path)
          <a href="{{ asset('storage/'.$game->file_path) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
            Unduh
          </a>
        @else
          <span class="text-muted">Tidak ada</span>
        @endif
      </td>

      <td class="text-center">
        @if($game->images->count() > 0)
          <img src="{{ asset('storage/'.$game->images->first()->image_path) }}" width="60" height="60" class="rounded object-fit-cover border">
          <br>
          <a href="#" data-bs-toggle="modal" data-bs-target="#imageModal{{ $game->id }}" class="small text-primary">
            Lihat semua
          </a>
        @else
          <span class="text-muted">Tidak ada</span>
        @endif
      </td>

      <td class="text-center">
        <a href="{{ route('admin.games.edit', $game->id) }}" class="btn btn-sm btn-warning">Edit</a>
        <a href="{{ route('admin.games.delete', $game->id) }}" onclick="return confirm('Hapus game ini?')" class="btn btn-sm btn-danger">Hapus</a>
        @if($game->is_custom && $game->requestByCustomer)
            <a href="{{ route('admin.games.chat', $game->id) }}" 
              class="btn btn-sm btn-primary">
              Chat
            </a>
        @endif
      </td>
    </tr>

    <!-- Modal Lihat Semua Gambar -->
    <div class="modal fade" id="imageModal{{ $game->id }}" tabindex="-1" aria-labelledby="imageModalLabel{{ $game->id }}" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="imageModalLabel{{ $game->id }}">Gambar {{ $game->title }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body d-flex flex-wrap justify-content-center gap-3">
            @foreach($game->images as $img)
              <img src="{{ asset('storage/'.$img->image_path) }}" width="150" class="rounded border">
            @endforeach
          </div>
        </div>
      </div>
    </div>

    @empty
    <tr>
      <td colspan="11" class="text-center text-muted">Belum ada data game.</td>
    </tr>
    @endforelse
  </tbody>
</table>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('searchInput');
    const suggestionsBox = document.getElementById('searchSuggestions');
    const rows = document.querySelectorAll('tbody tr');

    function clearSuggestions() {
        suggestionsBox.innerHTML = '';
        suggestionsBox.style.display = 'none';
    }

    function filterTable(keyword) {
        keyword = keyword.toLowerCase();

        rows.forEach(row => {
            const title = row.dataset.title || '';
            const customer = row.dataset.customer || '';

            const match =
                title.includes(keyword) ||
                customer.includes(keyword);

            row.style.display = match ? '' : 'none';
        });
    }

    // Ambil keyword unik
    const keywords = new Set();
    rows.forEach(row => {
        if (row.dataset.title) keywords.add(row.dataset.title);
        if (row.dataset.customer) keywords.add(row.dataset.customer);
    });

    searchInput.addEventListener('input', function () {

        const value = this.value.toLowerCase();
        clearSuggestions();

        if (!value) {
            rows.forEach(row => row.style.display = '');
            return;
        }

        filterTable(value);

        const matches = [...keywords].filter(k => k.includes(value));

        if (matches.length === 0) return;

        matches.slice(0, 5).forEach(match => {
            const item = document.createElement('button');
            item.type = 'button';
            item.className = 'list-group-item list-group-item-action';
            item.textContent = match;

            item.addEventListener('click', function () {
                searchInput.value = match;
                filterTable(match);
                clearSuggestions();
            });

            suggestionsBox.appendChild(item);
        });

        suggestionsBox.style.display = 'block';
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('#searchInput')) {
            clearSuggestions();
        }
    });

});
</script>

@endsection
