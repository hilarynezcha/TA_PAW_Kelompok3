<?php

namespace App\Http\Controllers;

use App\Models\KodePromo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KodePromoController extends Controller
{
    public function index()
    {
        $daftarPromo = KodePromo::latest()->get();

        return view('promo.index', compact('daftarPromo'));
    }

    public function create()
    {
        return view('promo.create');
    }

    public function store(Request $request)
    {
        $request->merge([
            'kode' => strtoupper(trim((string) $request->input('kode'))),
        ]);

        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:50', 'unique:kode_promos,kode'],
            'tipe_diskon' => ['required', Rule::in(['persen', 'nominal'])],
            'nilai_diskon' => [
                'required',
                'integer',
                'min:1',
                Rule::when($request->input('tipe_diskon') === 'persen', ['max:100']),
            ],
            'kuota' => ['required', 'integer', 'min:1'],
            'berlaku_mulai' => ['nullable', 'date'],
            'berlaku_sampai' => ['nullable', 'date', 'after_or_equal:berlaku_mulai'],
        ], [
            'kode.required' => 'Kode promo wajib diisi.',
            'kode.unique' => 'Kode promo sudah terdaftar.',
            'nilai_diskon.max' => 'Diskon persen maksimal 100%.',
            'berlaku_sampai.after_or_equal' => 'Tanggal berakhir harus sama atau setelah tanggal mulai.',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['terpakai'] = 0;

        KodePromo::create($validated);

        return redirect()->route('promo.index')->with('success', 'Kode promo berhasil ditambahkan.');
    }

    public function edit(KodePromo $promo)
    {
        return view('promo.edit', compact('promo'));
    }

    public function update(Request $request, KodePromo $promo)
    {
        $request->merge([
            'kode' => strtoupper(trim((string) $request->input('kode'))),
        ]);

        $validated = $request->validate([
            'kode' => [
                'required',
                'string',
                'max:50',
                Rule::unique('kode_promos', 'kode')->ignore($promo->id),
            ],
            'tipe_diskon' => ['required', Rule::in(['persen', 'nominal'])],
            'nilai_diskon' => [
                'required',
                'integer',
                'min:1',
                Rule::when($request->input('tipe_diskon') === 'persen', ['max:100']),
            ],
            'kuota' => ['required', 'integer', 'min:' . max(1, $promo->terpakai)],
            'berlaku_mulai' => ['nullable', 'date'],
            'berlaku_sampai' => ['nullable', 'date', 'after_or_equal:berlaku_mulai'],
        ], [
            'kode.required' => 'Kode promo wajib diisi.',
            'kode.unique' => 'Kode promo sudah digunakan promo lain.',
            'nilai_diskon.max' => 'Diskon persen maksimal 100%.',
            'kuota.min' => 'Kuota tidak boleh lebih kecil dari jumlah yang sudah terpakai (' . $promo->terpakai . ').',
            'berlaku_sampai.after_or_equal' => 'Tanggal berakhir harus sama atau setelah tanggal mulai.',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $promo->update($validated);

        return redirect()->route('promo.index')->with('success', 'Kode promo berhasil diperbarui.');
    }

    public function destroy(KodePromo $promo)
    {
        $promo->delete();

        return redirect()->route('promo.index')->with('success', 'Kode promo berhasil dihapus.');
    }
}