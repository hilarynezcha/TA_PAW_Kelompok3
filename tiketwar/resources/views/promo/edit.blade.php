@extends('layouts.main')

@section('title', 'Edit Kode Promo')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0">Edit Kode Promo</h1>
    <a href="{{ route('promo.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('promo.update', $promo) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="kode" class="form-label">Kode Promo</label>
                <input type="text" name="kode" id="kode" value="{{ old('kode', $promo->kode) }}"
                    class="form-control @error('kode') is-invalid @enderror"
                    style="text-transform: uppercase;" required>
                @error('kode')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="tipe_diskon" class="form-label">Tipe Diskon</label>
                    <select name="tipe_diskon" id="tipe_diskon" class="form-select @error('tipe_diskon') is-invalid @enderror" required>
                        <option value="nominal" @selected(old('tipe_diskon', $promo->tipe_diskon) === 'nominal')>Nominal (Rp)</option>
                        <option value="persen" @selected(old('tipe_diskon', $promo->tipe_diskon) === 'persen')>Persen (%)</option>
                    </select>
                    @error('tipe_diskon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="nilai_diskon" class="form-label">Nilai Diskon</label>
                    <input type="number" name="nilai_diskon" id="nilai_diskon" value="{{ old('nilai_diskon', $promo->nilai_diskon) }}"
                        min="1" class="form-control @error('nilai_diskon') is-invalid @enderror" required>
                    @error('nilai_diskon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="kuota" class="form-label">Kuota Pemakaian (Sudah terpakai: {{ $promo->terpakai }})</label>
                <input type="number" name="kuota" id="kuota" value="{{ old('kuota', $promo->kuota) }}"
                    min="{{ max(1, $promo->terpakai) }}" class="form-control @error('kuota') is-invalid @enderror" required>
                @error('kuota')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="berlaku_mulai" class="form-label">Berlaku Mulai (Opsional)</label>
                    <input type="date" name="berlaku_mulai" id="berlaku_mulai"
                        value="{{ old('berlaku_mulai', $promo->berlaku_mulai?->format('Y-m-d')) }}"
                        class="form-control @error('berlaku_mulai') is-invalid @enderror">
                    @error('berlaku_mulai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="berlaku_sampai" class="form-label">Berlaku Sampai (Opsional)</label>
                    <input type="date" name="berlaku_sampai" id="berlaku_sampai"
                        value="{{ old('berlaku_sampai', $promo->berlaku_sampai?->format('Y-m-d')) }}"
                        class="form-control @error('berlaku_sampai') is-invalid @enderror">
                    @error('berlaku_sampai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                    @checked(old('is_active', $promo->is_active))>
                <label class="form-check-label" for="is_active">
                    Aktifkan kode promo ini
                </label>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection