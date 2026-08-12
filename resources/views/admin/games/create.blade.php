@extends('layouts.navbar')

@section('title', 'Tambah Game')

@section('content')
<h2 class="fw-bold mb-4">Tambah Game Baru</h2>

<form action="{{ route('admin.games.store') }}" method="POST" enctype="multipart/form-data">
  @csrf
  <div class="mb-3">
    <label class="form-label">Judul</label>
    <input type="text" name="title" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" class="form-control" rows="3"></textarea>
  </div>

  <div class="mb-3">
    <label class="form-label">Harga</label>
    <input type="number" name="price" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Harga Promo (opsional)</label>
    <input type="number" name="promo_price" class="form-control">
  </div>

  <div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select" required>
      <option value="publish">Publish</option>
      <option value="private">Private</option>
    </select>
  </div>

  <div class="mb-3">
    <label class="form-label">Upload File Game (.zip/.rar/.txt)</label>
    <input type="file" name="file_path" class="form-control">
    <small class="text-muted">Maksimal 50MB</small>
  </div>

  <div class="mb-3">
    <label class="form-label">Gambar Game (bisa lebih dari 1)</label>
    <input type="file" name="images[]" class="form-control" multiple>
  </div>

  <button class="btn btn-success" type="submit">Simpan</button>
</form>
@endsection
