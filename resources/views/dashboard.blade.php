@extends('layouts.navbarcust')

@section('title', 'Dashboard Customer')

@section('content')

<div class="container mt-4">
    <h4 class="mb-3">Rekomendasi Game</h4>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Gambar</th>
                <th>Nama Game</th>
                <th>Rating</th>
                <th>Review</th>
            </tr>
        </thead>

        <tbody>
            @foreach($games as $index => $game)
            <tr>
                <td>{{ $index + 1 }}</td>
                
                <td>

                     @if($game->images->count() > 0)
                        <img src="{{ asset('storage/'.$game->images->first()->image_path) }}" 
                            class="card-img-top popup-trigger" 
                            style="width:100px;height:100px;object-fit:cover;border-radius:5px;" 
                            alt="{{ $game->title }}"
                            data-images='@json($game->images->pluck("image_path"))'>
                      @else
                        <img src="https://via.placeholder.com/400x200?text=No+Image" 
                            class="card-img-top" 
                            alt="No Image">
                      @endif
                </td>

                <td>{{ $game->title }}</td>

                <td>{{ number_format($game->ratings_avg_rating, 1) }} ⭐</td>

                <td>
                    <button class="btn btn-primary btn-sm"
                            onclick="showReviews({{ $game->id }}, '{{ $game->title }}')">
                        Review
                    </button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>



{{-- Bootstrap Modal --}}
<div class="modal fade" id="reviewModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="reviewGameTitle"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Rating</th>
                    <th>Review</th>
                </tr>
            </thead>
            <tbody id="reviewContent"></tbody>
        </table>
      </div>

    </div>
  </div>
</div>


<script>
function showReviews(gameId, gameTitle) {
    document.getElementById('reviewGameTitle').innerText = "Review: " + gameTitle;

    fetch(`/customer/reviews/${gameId}`)
        .then(res => res.json())
        .then(data => {
            let html = "";

            if (data.length === 0) {
                html = `
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            Belum ada review.
                        </td>
                    </tr>
                `;
            } else {
                data.forEach(r => {
                    html += `
                        <tr>
                            <td>${r.user?.name ?? 'Anonim'}</td>
                            <td>${r.rating} ⭐</td>
                            <td>${r.review ?? '-'}</td>
                        </tr>
                    `;
                });
            }

            document.getElementById("reviewContent").innerHTML = html;

            new bootstrap.Modal(document.getElementById('reviewModal')).show();
        });
}
</script>

@endsection
