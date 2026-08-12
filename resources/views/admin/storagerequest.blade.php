@extends('layouts.navbar')

@section('title', 'Kelola Request Game')

@section('content')
<div class="container py-4">
  <h3 class="fw-bold mb-4">Kelola Request Game Pelanggan</h3>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <table class="table table-bordered align-middle text-center">
    <thead class="table-dark">
      <tr>
        <th>#</th>
        <th>Customer</th>
        <th>Judul</th>
        <th>Storyline</th>
        <th>Budget</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($requests as $r)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $r->customer->name ?? 'N/A' }}</td>
          <td>{{ $r->title }}</td>
          <td>
            {{ Str::limit($r->storyline, 60) }}
            <br>
            <button class="btn btn-sm btn-info mt-1"
                    data-bs-toggle="modal"
                    data-bs-target="#detailModal{{ $r->id }}">
              Detail
            </button>
          </td>
          <td>Rp {{ number_format($r->budget, 0, ',', '.') }}</td>
          <td>
            @if($r->status === 'pending')
              <span class="badge bg-warning text-dark">Pending</span>
            @elseif($r->status === 'accepted')
              <span class="badge bg-success">Diterima</span>
            @else
              <span class="badge bg-danger">Ditolak</span>
            @endif
          </td>
          <td>
            @if($r->status === 'pending')
              <a href="{{ route('admin.storagerequest.update', [$r->id, 'accepted']) }}" class="btn btn-success btn-sm">Terima</a>
              <a href="{{ route('admin.storagerequest.update', [$r->id, 'declined']) }}" class="btn btn-danger btn-sm">Tolak</a>
            @else
              <span class="text-muted">Sudah {{ $r->status }}</span>
            @endif
          </td>
        </tr>
        <!-- Modal Detail -->
<div class="modal fade"
     id="detailModal{{ $r->id }}"
     tabindex="-1"
     aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">
          Detail Request - {{ $r->title }}
        </h5>
        <button type="button"
                class="btn-close"
                data-bs-dismiss="modal">
        </button>
      </div>

      <div class="modal-body text-start">
        <p><strong>Customer:</strong> {{ $r->customer->name ?? 'N/A' }}</p>
        <p><strong>Judul:</strong> {{ $r->title }}</p>
        <p><strong>Budget:</strong> Rp {{ number_format($r->budget, 0, ',', '.') }}</p>

        <hr>

        <p><strong>Storyline Lengkap:</strong></p>
        <div class="border rounded p-3 bg-light">
          {!! nl2br(e($r->storyline)) !!}
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary"
                data-bs-dismiss="modal">
          Tutup
        </button>
      </div>

    </div>
  </div>
</div>
      @empty
        <tr><td colspan="7" class="text-muted">Belum ada request game</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
