<?php

namespace App\Http\Controllers;

use App\Models\KodePromo;
use App\Models\Konser;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PesananController extends Controller
{
    public function index(): View
    {
        $daftarPesanan = Pesanan::with(['konser', 'kodePromo'])->latest()->get();
        return view('pesanan', compact('daftarPesanan'));
    }

    public function create(Konser $konser): View
    {
        return view('pesanan-create', compact('konser'));
    }

    public function store(Request $request, Konser $konser): RedirectResponse
    {
        $data = $request->validate([
            'nama_pemesan' => ['required', 'string', 'max:100'],
            'email'        => ['required', 'email', 'max:100'],
            'jumlah'       => ['required', 'integer', 'min:1'],
            'kode_promo'   => ['nullable', 'string', 'max:50'],
        ]);

        $kodeInput = strtoupper(trim((string) ($data['kode_promo'] ?? '')));

        DB::transaction(function () use ($konser, $data, $kodeInput) {
            $terkunci = Konser::lockForUpdate()->findOrFail($konser->id);

            if ($data['jumlah'] > $terkunci->sisa) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Sisa tiket hanya ' . $terkunci->sisa . '.',
                ]);
            }

            $promo = null;
            if ($kodeInput !== '') {
                $promo = KodePromo::where('kode', $kodeInput)->lockForUpdate()->first();

                if (! $promo) {
                    throw ValidationException::withMessages([
                        'kode_promo' => 'Kode promo tidak dikenal.',
                    ]);
                }

                $alasanTidakValid = $promo->cekAlasanTidakValid();
                if ($alasanTidakValid !== null) {
                    throw ValidationException::withMessages([
                        'kode_promo' => $alasanTidakValid,
                    ]);
                }
            }

            $subtotal = $terkunci->harga * $data['jumlah'];
            $potongan = 0;

            if ($promo) {
                $potongan = min($subtotal, $promo->hitungPotongan($subtotal));
            }

            $totalAkhir = max(0, $subtotal - $potongan);

            Pesanan::create([
                'konser_id'      => $terkunci->id,
                'nama_pemesan'   => $data['nama_pemesan'],
                'email'          => $data['email'],
                'jumlah'         => $data['jumlah'],
                'harga_satuan'   => $terkunci->harga,
                'total'          => $totalAkhir,
                'status'         => Pesanan::MENUNGGU_BAYAR,
                'kode_promo_id'  => $promo?->id,
                'potongan_harga' => $potongan,
            ]);

            $terkunci->decrement('sisa', $data['jumlah']);

            if ($promo) {
                $promo->increment('terpakai');
            }
        });

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan berhasil dibuat. Status: menunggu bayar.');
    }

    public function bayar(Pesanan $pesanan): RedirectResponse
    {
        $berhasil = DB::transaction(function () use ($pesanan) {
            $terkunci = Pesanan::lockForUpdate()->findOrFail($pesanan->id);

            if ($terkunci->status !== Pesanan::MENUNGGU_BAYAR) {
                return false;
            }

            $terkunci->update(['status' => Pesanan::LUNAS]);
            return true;
        });

        if (! $berhasil) {
            return redirect()->route('pesanan.index')
                ->with('error', 'Hanya pesanan menunggu bayar yang bisa dibayar.');
        }

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan ditandai lunas.');
    }

    public function batal(Pesanan $pesanan): RedirectResponse
    {
        $berhasil = DB::transaction(function () use ($pesanan) {
            $terkunci = Pesanan::lockForUpdate()->findOrFail($pesanan->id);

            if ($terkunci->status !== Pesanan::MENUNGGU_BAYAR) {
                return false;
            }

            Konser::lockForUpdate()->findOrFail($terkunci->konser_id)
                ->increment('sisa', $terkunci->jumlah);

            if ($terkunci->kode_promo_id) {
                $promoTerkunci = KodePromo::lockForUpdate()->find($terkunci->kode_promo_id);
                if ($promoTerkunci && $promoTerkunci->terpakai > 0) {
                    $promoTerkunci->decrement('terpakai');
                }
            }

            $terkunci->update(['status' => Pesanan::BATAL]);
            return true;
        });

        if (! $berhasil) {
            return redirect()->route('pesanan.index')
                ->with('error', 'Hanya pesanan menunggu bayar yang bisa dibatalkan.');
        }

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan dibatalkan, stok tiket dan kuota promo dikembalikan.');
    }
}