@extends('layouts.navbar')
@section('title', 'Review Game')

@section('content')

<h3 class="fw-bold mb-4">📊 Daftar Review Game</h3>

<div class="card shadow-sm">
    <div class="card-body">

        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th width="60">No</th>
                    <th>Judul Game</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($games as $index => $game)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $game->title }}</td>
                        <td>
                            <button class="btn btn-primary btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#reviewModal{{ $game->id }}">
                                Lihat Review
                            </button>
                        </td>
                    </tr>

                    {{-- ========================= --}}
                    {{-- MODAL REVIEW PER GAME --}}
                    {{-- ========================= --}}

                    <div class="modal fade" id="reviewModal{{ $game->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h5 class="modal-title">
                                        Review untuk: <b>{{ $game->title }}</b>
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">

                                    @if($game->ratings->count() > 0)

                                        @foreach($game->ratings as $rate)
                                            <div class="border rounded p-3 mb-3">

                                                {{-- Nama User --}}
                                                <strong>{{ $rate->user->name ?? 'Customer' }}</strong>

                                                {{-- Rating --}}
                                                <span class="text-warning">({{ $rate->rating }} ★)</span>

                                                {{-- Review --}}
                                                <p class="mt-2 mb-0">
                                                    {{ $rate->review ?? 'Tidak ada review.' }}
                                                </p>

                                            </div>
                                        @endforeach

                                    @else
                                        <p class="text-muted text-center">
                                            Belum ada review untuk game ini.
                                        </p>
                                    @endif

                                </div>

                                <div class="modal-footer">
                                    <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                </div>

                            </div>
                        </div>
                    </div>

                @endforeach
            </tbody>
        </table>

    </div>
</div>

@endsection
