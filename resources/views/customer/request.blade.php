@extends('layouts.navbarcust')

@section('title', 'Request Game')

@section('content')
<div class="container py-4">
  <h3 class="fw-bold mb-4">Request Game Baru</h3>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <form action="{{ route('customer.request.store') }}" method="POST" class="card shadow-sm p-4">
    @csrf

    <div class="mb-3">
      <label class="form-label">Judul Game</label>
      <input type="text" name="title" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Storyline</label>
      <textarea name="storyline" rows="4" class="form-control" required></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Budget </label>
      <input type="number" name="budget" class="form-control" placeholder="Contoh: 1000000" required>
    </div>

    <button type="submit" class="btn btn-primary w-100">Kirim Request</button>
  </form>
</div>
@endsection
