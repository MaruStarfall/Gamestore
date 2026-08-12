@extends('layouts.navbar')

@section('title', 'Dashboard Admin')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold text-primary">📊 Dashboard Admin</h2>
    <p class="text-muted">Selamat datang, {{ Auth::user()->name }}</p>
</div>

{{-- ================= SUMMARY CARD ================= --}}
<div class="row g-4 mb-4">

    <div class="col-md-4">
        <div class="card shadow-sm border-0 p-3"
             style="border-radius: 16px; background: linear-gradient(135deg, #4e73df, #224abe); color: white;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-light mb-1">Total Game</h5>
                    <h1 class="fw-bold">{{ $totalGame }}</h1>
                </div>
                <i class="bi bi-controller fs-1 opacity-75"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0 p-3"
             style="border-radius: 16px; background: linear-gradient(135deg, #1cc88a, #13855c); color: white;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-light mb-1">Total Request</h5>
                    <h1 class="fw-bold">{{ $totalRequest }}</h1>
                </div>
                <i class="bi bi-envelope-paper fs-1 opacity-75"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0 p-3"
             style="border-radius: 16px; background: linear-gradient(135deg, #f6c23e, #dda20a); color: white;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-light mb-1">Total Customer</h5>
                    <h1 class="fw-bold">{{ $totalCustomer }}</h1>
                </div>
                <i class="bi bi-people fs-1 opacity-75"></i>
            </div>
        </div>
    </div>

</div>
<form method="GET" class="mb-3">
    <div class="row align-items-end">
        <div class="col-md-3">
            <label class="form-label fw-bold">Pilih Tahun</label>
            <select name="year" class="form-select" onchange="this.form.submit()">
                @for($y = now()->year; $y >= now()->year - 5; $y--)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>
                        {{ $y }}
                    </option>
                @endfor
            </select>
        </div>
    </div>
</form>
{{-- ================= CHART PEMBAYARAN ================= --}}
<div class="card shadow-sm border-0" style="border-radius: 16px;">
    <div class="card-body">

        <h4 class="fw-bold mb-4">
            📅 Pembayaran Per Bulan ({{ $year }})
        </h4>

        <canvas id="paymentChart" height="100"></canvas>

    </div>
</div>

{{-- ================= SCRIPT ================= --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4"></script>

@php
    $namaBulan = [
        1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',
        7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
    ];

    $mapMonth = $paymentPerMonth->pluck('total','month')->toArray();

    $labels = [];
    $data = [];

    for($i=1; $i<=12; $i++){
        $labels[] = $namaBulan[$i];
        $data[] = $mapMonth[$i] ?? 0;
    }
@endphp

<script>
    var ctx = document.getElementById('paymentChart').getContext('2d');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($labels),
            datasets: [{
                label: 'Total Pembayaran',
                data: @json($data),
                backgroundColor: 'rgba(28, 200, 138, 0.7)',
                borderColor: 'rgba(28, 200, 138, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true,
                        stepSize: 50000, // 👈 interval 50k
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }]
            },
            tooltips: {
                callbacks: {
                    label: function(tooltipItem) {
                        return 'Rp ' + tooltipItem.yLabel.toLocaleString('id-ID');
                    }
                }
            }
        }
    });
</script>

@endsection
