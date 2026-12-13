@extends('layouts.main')

@section('title', $konser->nama) 

@section('content')
<a href="{{ route('konser.index') }}" class="btn btn-outline-secondary mb-3">&larr; Kembali ke daftar</a>

<div class="card">
    <div class="card-body">
        <h1 class="card-title h3">{{ $konser->nama }}</h1> 
        <p class="text-muted mb-1">Promotor: {{ $konser->promotor->nama }}</p> 
        <p class="text-muted mb-1">Kota: {{ $konser->kota }}</p>
        <p class="mb-1">Tanggal: {{ date('d-m-Y', strtotime($konser->tanggal)) }}</p>
        @if ($konser->deskripsi)
            <p class="mb-2 mt-2"><strong>Deskripsi:</strong><br> {{ $konser->deskripsi }}</p>
        @endif
        <p class="mb-1">Harga: Rp{{ number_format($konser->harga, 0, ',', '.') }}</p>
        <p>Sisa tiket: {{ $konser->sisa }}</p>

        @if ($konser->sisa > 0)
            <a href="{{ route('pesanan.create', $konser) }}" class="btn btn-primary">War Tiket Sekarang</a>
        @else
            <button class="btn btn-secondary" disabled>Sold Out</button>
        @endif

        @auth
            <a href="{{ route('konser.edit', ['id' => $konser->id]) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('konser.destroy', ['id' => $konser->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus konser ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
        @endauth
    </div>
</div>
@endsection
