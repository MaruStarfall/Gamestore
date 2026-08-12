@extends('layouts.navbarcust')

@section('title', 'Status Request Game')

@section('content')
<div class="container py-4">
  <h3 class="fw-bold mb-4">Status Request Game</h3>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <table class="table table-bordered align-middle text-center">
    <thead class="table-dark">
      <tr>
        <th>#</th>
        <th>Judul</th>
        <th>Budget</th>
        <th>Status</th>
        <th>Dibuat</th>
      </tr>
    </thead>
    <tbody>
      @forelse($requests as $r)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $r->title }}</td>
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
          <td>{{ $r->created_at->format('d M Y') }}</td>
        </tr>
      @empty
        <tr><td colspan="5" class="text-muted">Belum ada request</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
