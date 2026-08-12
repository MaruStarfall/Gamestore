@extends('layouts.navbar')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="p-4">

    <div class="mb-4">
        <h1 class="fw-bold text-primary mb-1">📊 Laporan Penjualan Game</h1>
        <p class="text-muted">Pantau seluruh transaksi penjualan game</p>
    </div>

    {{-- FILTER --}}
    <div class="card shadow-sm mb-4 border-0">
        <div class="card-body">
            <form action="" method="GET" class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="start" value="{{ request('start') }}" class="form-control">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tanggal Akhir</label>
                    <input type="date" name="end" value="{{ request('end') }}" class="form-control">
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <button class="btn btn-primary px-4 me-2">
                        <i class="bi bi-funnel"></i> Filter
                    </button>

                    @if(request('start') || request('end'))
                        <a href="{{ route('admin.laporan') }}" class="btn btn-outline-danger">Reset</a>
                    @endif
                </div>
                <a href="{{ route('admin.laporan.export', ['start'=>request('start'), 'end'=>request('end')]) }}"
                    class="btn btn-success px-4">
                    <i class="bi bi-file-earmark-excel"></i> Export Excel
                </a>


            </form>
        </div>
    </div>

    {{-- TABEL --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body table-responsive">
            <table id="laporanTable" class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama Game</th>
                        <th>Customer</th>
                        <th>Harga</th>
                        <th>Tipe</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($laporan as $row)
                    <tr>
                        <td></td>

                        <td class="fw-semibold">
                            {{ $row->game->title ?? '-' }}
                        </td>

                        <td>{{ $row->customer->name ?? '-' }}</td>

                        <td class="fw-bold text-success">
                            Rp {{ number_format($row->harga ?? 0, 0, ',', '.') }}
                        </td>

                        <td>
                            @if($row->is_custom == 1)
                                <span class="badge bg-purple text-white px-3 py-2" style="background:#6f42c1;">Permintaan</span>
                            @else
                                <span class="badge bg-primary px-3 py-2">Standar</span>
                            @endif
                        </td>

                        <td class="text-muted">
                            {{ $row->created_at ? $row->created_at->format('d M Y • H:i') : '-' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- PAGINATION JS --}}
        <div class="card-footer d-flex justify-content-center">
            <nav>
                <ul id="pagination" class="pagination mb-0"></ul>
            </nav>
        </div>
    </div>

    {{-- TOTAL --}}
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-body text-end">
            <h4 class="fw-bold">Total Pendapatan</h4>
            <p class="fs-3 fw-bold text-success">
                Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}
            </p>
        </div>
    </div>

</div>

{{-- JAVASCRIPT PAGINATION --}}
<script>
document.addEventListener("DOMContentLoaded", function () {

    let table = document.getElementById("laporanTable");
    let tbody = table.querySelector("tbody");
    let rows = tbody.querySelectorAll("tr");

    let perPage = 25; // BATASI 25 DATA PER HALAMAN
    let currentPage = 1;
    let totalRows = rows.length;
    let totalPages = Math.ceil(totalRows / perPage);

    function renderTable() {
        tbody.querySelectorAll("tr").forEach((row) => row.style.display = "none");

        let start = (currentPage - 1) * perPage;
        let end = start + perPage;

        rows.forEach((row, index) => {
            if (index >= start && index < end) {
                row.style.display = "";
                row.querySelector("td:first-child").innerText = index + 1; // numbering
            }
        });

        renderPagination();
    }

    function renderPagination() {
        let pag = document.getElementById("pagination");
        pag.innerHTML = "";

        for (let i = 1; i <= totalPages; i++) {
            pag.innerHTML += `
                <li class="page-item ${i === currentPage ? 'active' : ''}">
                    <a class="page-link" href="#">${i}</a>
                </li>`;
        }

        document.querySelectorAll("#pagination .page-link").forEach((btn) => {
            btn.addEventListener("click", function (e) {
                e.preventDefault();
                currentPage = parseInt(this.innerText);
                renderTable();
            });
        });
    }

    renderTable();
});
</script>

@endsection
