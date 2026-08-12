@extends('layouts.navbarcust')

@section('title', 'Riwayat Pembelian')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">Riwayat Pembelian</h3>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>#</th>
                    <th>Game</th>
                    <th>Harga</th>
                    <th>Tanggal Pembelian</th>
                    <th>Transaksi</th>
                    <th>File</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $payment->game->title }}</td>
                    <td class="text-center">
                        Rp {{ number_format($payment->amount, 0, ',', '.') }}
                    </td>
                    <td class="text-center">
                        {{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y H:i') }}
                    </td>
                    <td class="text-center">
                        <small>{{ $payment->transaction_id }}</small>
                    </td>
                    <td class="text-center">
                        @if($payment->game->file_path)
                            <a href="{{ asset('storage/'.$payment->game->file_path) }}"
                               class="btn btn-sm btn-success"
                               target="_blank">
                               Unduh
                            </a>
                        @else
                            <span class="text-muted">Belum tersedia</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-3">
                        Belum ada pembelian.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection