@extends('layouts.main')

@section('title', 'Laporan Penjualan')

@section('content')
<h1 class="mb-3">Laporan Penjualan</h1>

{{-- Ringkasan --}}
<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <div class="display-6">{{ $totalPesanan }}</div>
                <div class="text-muted">Total Pesanan</div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <div class="h2 mt-2">Rp{{ number_format($pendapatan, 0, ',', '.') }}</div>
                <div class="text-muted">Pendapatan (Lunas)</div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <div class="display-6">{{ $perStatus->get('menunggu_bayar', 0) }}</div>
                <div class="text-muted">Menunggu Bayar</div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <div class="display-6">{{ $perStatus->get('batal', 0) }}</div>
                <div class="text-muted">Dibatalkan</div>
            </div>
        </div>
    </div>
</div>

{{-- Filter --}}
<form action="{{ route('laporan.index') }}" method="GET" class="row g-2 align-items-end mb-3">
    <div class="col-md-3">
        <label for="status" class="form-label">Status</label>
        <select name="status" id="status" class="form-select">
            <option value="">Semua status</option>
            <option value="menunggu_bayar" @selected(request('status') == 'menunggu_bayar')>Menunggu bayar</option>
            <option value="lunas" @selected(request('status') == 'lunas')>Lunas</option>
            <option value="batal" @selected(request('status') == 'batal')>Batal</option>
        </select>
    </div>

    <div class="col-md-3">
        <label for="dari" class="form-label">Dari tanggal</label>
        <input type="date" name="dari" id="dari" class="form-control" value="{{ request('dari') }}">
    </div>

    <div class="col-md-3">
        <label for="sampai" class="form-label">Sampai tanggal</label>
        <input type="date" name="sampai" id="sampai" class="form-control" value="{{ request('sampai') }}">
    </div>

    <div class="col-md-3">
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

{{-- Grafik --}}
<div class="row mb-4">
    <div class="col-md-7 mb-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Jumlah Tiket Terjual per Konser</h5>
                <canvas id="grafikKonser"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-5 mb-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Pesanan Berdasarkan Status</h5>
                <canvas id="grafikStatus"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Tabel Pesanan --}}
<div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Pemesan</th>
                <th>Konser</th>
                <th>Jumlah</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($daftarPesanan as $pesanan)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $pesanan->created_at->format('d-m-Y H:i') }}</td>
                <td>{{ $pesanan->nama_pemesan }}</td>
                <td>{{ $pesanan->konser->nama }}</td>
                <td>{{ $pesanan->jumlah }}</td>
                <td>Rp{{ number_format($pesanan->total, 0, ',', '.') }}</td>
                <td>
                    @include('partials.badge-status', ['status' => $pesanan->status])
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada pesanan yang cocok.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Tombol Unduh --}}
<div class="d-flex gap-2 mb-3">
    <a href="{{ route('laporan.pdf', request()->query()) }}" class="btn btn-danger">
        Unduh PDF
    </a>

    <a href="{{ route('laporan.export', request()->query()) }}" class="btn btn-success">
        Unduh Excel (CSV)
    </a>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Grafik jumlah tiket terjual per konser
    const labelsKonser = @json($grafikKonser->keys()->values());
    const dataKonser = @json($grafikKonser->values());

    new Chart(document.getElementById('grafikKonser'), {
        type: 'bar',
        data: {
            labels: labelsKonser,
            datasets: [{
                label: 'Jumlah Tiket Terjual',
                data: dataKonser,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgb(54, 162, 235)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

    // Grafik jumlah pesanan berdasarkan status
    const labelsStatus = @json($grafikStatus->keys()->values());
    const dataStatus = @json($grafikStatus->values());

    // Warna ditentukan berdasarkan nama status
    const warnaStatus = {
        'menunggu_bayar': '#ffc107',
        'lunas': '#198754',
        'batal': '#dc3545'
    };

    const warnaGrafik = labelsStatus.map(status => warnaStatus[status]);

    new Chart(document.getElementById('grafikStatus'), {
        type: 'doughnut',
        data: {
            labels: labelsStatus,
            datasets: [{
                data: dataStatus,
                backgroundColor: warnaGrafik
            }]
        },
        options: {
            responsive: true
        }
    });
</script>
@endsection
