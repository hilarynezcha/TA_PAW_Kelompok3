@extends('layouts.main')

@section('title', 'Kelola Kode Promo')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0">Kelola Kode Promo</h1>
    <a href="{{ route('promo.create') }}" class="btn btn-success">Tambah Promo</a>
</div>

<div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Diskon</th>
                <th>Kuota (Sisa)</th>
                <th>Masa Berlaku</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftarPromo as $promo)
            @php
                $hariIni = today();
                $belumMulai = $promo->berlaku_mulai && $hariIni->lt($promo->berlaku_mulai);
                $kedaluwarsa = $promo->berlaku_sampai && $hariIni->gt($promo->berlaku_sampai);
                $habis = $promo->sisaKuota() === 0;
            @endphp
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><strong>{{ $promo->kode }}</strong></td>
                <td>
                    @if ($promo->tipe_diskon === 'persen')
                        {{ $promo->nilai_diskon }}%
                    @else
                        Rp{{ number_format($promo->nilai_diskon, 0, ',', '.') }}
                    @endif
                </td>
                <td>
                    {{ $promo->terpakai }} / {{ $promo->kuota }}
                    <span class="badge bg-info text-dark ms-1">Sisa: {{ $promo->sisaKuota() }}</span>
                </td>
                <td>
                    @if (!$promo->berlaku_mulai && !$promo->berlaku_sampai)
                        <span class="text-muted">Tanpa batas waktu</span>
                    @else
                        {{ $promo->berlaku_mulai ? $promo->berlaku_mulai->format('d-m-Y') : 'Sekarang' }}
                        s/d
                        {{ $promo->berlaku_sampai ? $promo->berlaku_sampai->format('d-m-Y') : 'Seterusnya' }}
                    @endif
                </td>
                <td>
                    @if (!$promo->is_active)
                        <span class="badge bg-secondary">Nonaktif</span>
                    @elseif ($kedaluwarsa)
                        <span class="badge bg-danger">Kedaluwarsa</span>
                    @elseif ($belumMulai)
                        <span class="badge bg-warning text-dark">Belum Mulai</span>
                    @elseif ($habis)
                        <span class="badge bg-danger">Kuota Habis</span>
                    @else
                        <span class="badge bg-success">Aktif</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('promo.edit', $promo) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('promo.destroy', $promo) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kode promo {{ $promo->kode }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Belum ada kode promo.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection