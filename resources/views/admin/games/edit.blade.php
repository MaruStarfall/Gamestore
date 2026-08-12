@extends('layouts.navbar')

@section('title', 'Edit Game')

@section('content')
<h2 class="fw-bold mb-4">Edit Game</h2>

<form action="{{ route('admin.games.update', $game->id) }}" method="POST" enctype="multipart/form-data">
  @csrf
  <div class="mb-3">
    <label class="form-label">Judul</label>
    <input type="text" name="title" value="{{ $game->title }}" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" class="form-control" rows="3">{{ $game->description }}</textarea>
  </div>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Harga</label>
      <input type="number" name="price" value="{{ $game->price }}" class="form-control" required>
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Harga Promo</label>
      <input type="number" name="promo_price" value="{{ $game->promo_price }}" class="form-control">
    </div>
  </div>

  <div class="mb-3">
    <label class="form-label">Status Katalog</label>
    <select name="status" class="form-select" required>
      <option value="publish" {{ $game->status == 'publish' ? 'selected' : '' }}>Publish</option>
      <option value="private" {{ $game->status == 'private' ? 'selected' : '' }}>Private</option>
    </select>
  </div>

  <hr>
  <h5 class="fw-bold mb-3 text-primary">Progress Pengembangan</h5>
  
  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Tahap Saat Ini</label>
      <select name="progress_status" class="form-select">
        <option value="">-- Pilih Status --</option>
        @foreach(['Riset Gameplay','Pembuatan Asset', 'Development', 'Testing', 'Selesai'] as $stat)
          <option value="{{ $stat }}" {{ $game->progress_status == $stat ? 'selected' : '' }}>
            {{ ucwords($stat) }}
          </option>
        @endforeach
      </select>
    </div>

    <div class="col-md-6 mb-3">
      <label class="form-label">Durasi Kerja</label>
      <div class="input-group">
        <input type="number" name="progress_value" value="{{ $game->progress_value }}" class="form-control" placeholder="Angka">
        <select name="progress_unit" class="form-select" style="max-width: 120px;">
          <option value="Hari" {{ $game->progress_unit == 'Hari' ? 'selected' : '' }}>Hari</option>
          <option value="Minggu" {{ $game->progress_unit == 'Minggu' ? 'selected' : '' }}>Minggu</option>
        </select>
      </div>
    </div>
  </div>
  <hr>

  <div class="mb-3">
    <label class="form-label">Upload Gambar Baru (opsional)</label>
    <input type="file" name="images[]" class="form-control" multiple>
  </div>

  <div class="mb-3">
    <label class="form-label">Gambar Saat Ini:</label><br>
    @foreach($game->images as $img)
      <img src="{{ asset('storage/'.$img->image_path) }}" width="100" class="rounded me-2 mb-2 border">
    @endforeach
  </div>
  
  <div class="mb-3">
    <label class="form-label">Upload File Game (.zip/.rar/.txt)</label>
    <input type="file" name="file_path" class="form-control">
    <small class="text-muted">Maksimal 50MB. Kosongkan jika tidak ingin mengganti file.</small>
  </div>

  <div class="mt-4 mb-5">
    <button class="btn btn-primary px-4" type="submit">Update Data Game</button>
    <a href="{{ route('admin.games.index') }}" class="btn btn-secondary px-4">Batal</a>
  </div>
</form>
@endsection