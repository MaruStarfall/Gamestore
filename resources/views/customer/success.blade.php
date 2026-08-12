@extends('layouts.navbarcust')

@section('title', 'Pembayaran Berhasil')

@section('content')
<div class="text-center py-5">
  <h1 class="text-success fw-bold">🎉 Pembayaran Berhasil!</h1>
  <p class="text-muted mb-4">Terima kasih telah membeli game di platform kami.</p>

  <a href="{{ route('customer.katalog') }}" class="btn btn-primary">
    <i class="bi bi-controller"></i> Kembali ke Katalog
  </a>
</div>
@endsection
