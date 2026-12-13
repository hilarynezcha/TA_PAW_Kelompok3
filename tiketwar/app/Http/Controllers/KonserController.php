<?php

namespace App\Http\Controllers;

use App\Models\Konser;
use App\Models\Promotor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class KonserController extends Controller
{
    public function index(Request $request): View
    {
        $daftarKota = Konser::select('kota')->distinct()->orderBy('kota')->pluck('kota');

        $daftarkonser = Konser::with('promotor')
            ->when($request->query('kota'), fn ($query, $kota) => $query->where('kota', $kota))
            ->orderBy('tanggal')
            ->get();

        return view('konser', compact('daftarkonser', 'daftarKota'));
    }

    public function show($id): View
    {
        $konser = Konser::with('promotor')->findOrFail($id);
        return view('konser-detail', compact('konser'));
    }

    public function create(): View
    {
        $daftarPromotor = Promotor::orderBy('nama')->get();
        return view('konser-create', compact('daftarPromotor'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'promotor_id' => ['required', 'exists:promotors,id'],
            'nama'        => ['required', 'string', 'max:255'],
            'kota'        => ['required', 'string', 'max:100'],
            'harga'       => ['required', 'integer', 'min:0'],
            'sisa'        => ['required', 'integer', 'min:0'],
            'tanggal'     => ['required', 'date'],
            'deskripsi'   => ['nullable', 'string'],
            'poster'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'poster.image' => 'Berkas poster harus berupa gambar.',
            'poster.mimes' => 'Format poster harus JPG, JPEG, PNG, atau WEBP.',
            'poster.max'   => 'Ukuran poster maksimal 2 MB.',
        ]);

        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        Konser::create($data);

        return redirect()->route('konser.index')
            ->with('success', 'Konser berhasil ditambahkan.');
    }

    public function edit($id): View
    {
        $konser = Konser::findOrFail($id);
        $daftarPromotor = Promotor::orderBy('nama')->get();

        return view('konser-edit', compact('konser', 'daftarPromotor'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $konser = Konser::findOrFail($id);

        $data = $request->validate([
            'promotor_id' => ['required', 'exists:promotors,id'],
            'nama'        => ['required', 'string', 'max:255'],
            'kota'        => ['required', 'string', 'max:100'],
            'harga'       => ['required', 'integer', 'min:0'],
            'sisa'        => ['required', 'integer', 'min:0'],
            'tanggal'     => ['required', 'date'],
            'deskripsi'   => ['nullable', 'string'],
            'poster'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'poster.image' => 'Berkas poster harus berupa gambar.',
            'poster.mimes' => 'Format poster harus JPG, JPEG, PNG, atau WEBP.',
            'poster.max'   => 'Ukuran poster maksimal 2 MB.',
        ]);

        if ($request->hasFile('poster')) {
            if ($konser->poster && Storage::disk('public')->exists($konser->poster)) {
                Storage::disk('public')->delete($konser->poster);
            }
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        } else {
            unset($data['poster']);
        }

        $konser->update($data);

        return redirect()->route('konser.index')
            ->with('success', 'Konser berhasil diubah.');
    }

    public function destroy($id): RedirectResponse
    {
        $konser = Konser::findOrFail($id);

        if ($konser->poster && Storage::disk('public')->exists($konser->poster)) {
            Storage::disk('public')->delete($konser->poster);
        }

        $konser->delete();

        return redirect()->route('konser.index')
            ->with('success', 'Konser berhasil dihapus.');
    }
}
