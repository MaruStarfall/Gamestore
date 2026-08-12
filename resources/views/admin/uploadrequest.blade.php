@extends('layouts.navbar')

@section('content')
<div class="container-fluid mt-4">
  <h3 class="mb-4">Upload Game dari Request Customer</h3>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  <div class="row mb-3">
    <div class="col-md-6 position-relative">
        <input type="text"
               id="searchInput"
               class="form-control"
               placeholder="Cari customer atau judul game..."
               autocomplete="off">

        <div id="searchSuggestions"
             class="list-group position-absolute w-100"
             style="z-index: 1000; display: none;">
        </div>
    </div>
</div>


  @if($acceptedRequests->isEmpty())
    <div class="alert alert-info">Belum ada request game yang diterima.</div>
  @else
    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark text-center">
          <tr>
            <th>#</th>
            <th>Customer</th>
            <th>Judul</th>
            <th>Storyline</th>
            <th>Budget</th>
            <th>Harga</th>
            <th>Promo</th>
            <th>Upload Gambar</th>
            <th>Upload File Game</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($acceptedRequests as $req)
          @php
              $lock = $req->lock ? $req->lock->locked : false;
          @endphp
          <tr
    data-customer="{{ strtolower($req->customer->name) }}"
    data-title="{{ strtolower($req->title) }}"
>

            <td>{{ $loop->iteration }}</td>
            <td>{{ $req->customer->name }}</td>
            <td>
              <input type="text" class="form-control" name="title" 
                     value="{{ old('title', $req->title) }}" readonly
                     {{ $lock ? 'disabled' : '' }}>
            </td>
            <td class="text-center">
              <button type="button" class="btn btn-outline-primary btn-sm" 
                      data-bs-toggle="modal" data-bs-target="#storylineModal{{ $req->id }}"
                      {{ $lock ? 'disabled' : '' }}>
                Lihat
              </button>
            </td>
            <td>
              <input type="number" class="form-control" value="{{ old('budget', $req->budget) }}" readonly
                     {{ $lock ? 'disabled' : '' }}>
            </td>

            <form action="{{ route('admin.uploadrequest.upload', $req->id) }}" 
                  method="POST" enctype="multipart/form-data">
              @csrf
              <td>
                <input type="number" name="price" class="form-control" 
                       value="{{ old('price') }}" placeholder="Harga game" required
                       {{ $lock ? 'disabled' : '' }}>
              </td>
              <td>
                <input type="number" name="promo_price" class="form-control" 
                       value="{{ old('promo_price') }}" placeholder="Promo (opsional)"
                       {{ $lock ? 'disabled' : '' }}>
              </td>
              <td>
                <input type="file" name="image" class="form-control" accept="image/*"
                       {{ $lock ? 'disabled' : '' }}>
              </td>
              <td>
                <input type="file" name="game_file" class="form-control" accept=".zip,.rar,.exe,.apk"
                       {{ $lock ? 'disabled' : '' }}>
              </td>
              <td class="text-center">
                <button type="submit" class="btn btn-success btn-sm" {{ $lock ? 'disabled' : '' }}>
                  <i class="bi bi-upload"></i> Upload
                </button>

                <button type="button"
                        class="btn btn-sm lock-row-btn {{ $lock ? 'btn-secondary' : 'btn-warning' }}"
                        data-request-id="{{ $req->id }}"
                        data-locked="{{ $lock ? 1 : 0 }}">
                    {{ $lock ? '🔒 Terkunci' : '🔓 Terbuka' }}
                </button>


              </td>
            </form>
          </tr>

          <!-- Modal Bootstrap untuk Storyline -->
          <div class="modal fade" id="storylineModal{{ $req->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Storyline Request</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <p>{{ $req->storyline }}</p>
                </div>
              </div>
            </div>
          </div>

          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</div>
@endsection

@section('scripts')

<!-- Muat SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.lock-row-btn').forEach(btn => {

        btn.addEventListener('click', function () {

            const requestId = btn.dataset.requestId;
            const isLocked = btn.dataset.locked === "1";
            const row = btn.closest('tr');

            Swal.fire({
                title: isLocked ? "Buka Form?" : "Kunci Form?",
                text: isLocked
                    ? "Semua field dan tombol akan aktif kembali."
                    : "Semua field dan tombol akan dikunci.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: isLocked ? "Ya, buka!" : "Ya, kunci!",
                cancelButtonText: "Batal"
            }).then(result => {

                if (!result.isConfirmed) return;

                fetch(`/admin/uploadrequest/lock/${requestId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(res => res.json())
                .then(data => {

                    if (!data.success) {
                        Swal.fire("Gagal", "Aksi gagal.", "error");
                        return;
                    }

                    // 🔐 TOTAL LOCK / UNLOCK (KECUALI tombol lock)
                    row.querySelectorAll('input, select, textarea, button:not(.lock-row-btn)')
                       .forEach(el => el.disabled = data.locked);

                    // Update tombol lock
                    btn.dataset.locked = data.locked ? "1" : "0";
                    btn.textContent = data.locked ? "🔒 Terkunci" : "🔓 Terbuka";
                    btn.classList.toggle('btn-secondary', data.locked);
                    btn.classList.toggle('btn-warning', !data.locked);

                    Swal.fire({
                        icon: 'success',
                        title: data.locked ? 'Form dikunci' : 'Form dibuka',
                        timer: 1200,
                        showConfirmButton: false
                    });
                });
            });
        });

    });

});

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
            const customer = row.dataset.customer;
            const title = row.dataset.title;

            const match =
                customer.includes(keyword) ||
                title.includes(keyword);

            row.style.display = match ? '' : 'none';
        });
    }

    // Ambil data unik (customer + title)
    const keywords = new Set();
    rows.forEach(row => {
        keywords.add(row.dataset.customer);
        keywords.add(row.dataset.title);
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

