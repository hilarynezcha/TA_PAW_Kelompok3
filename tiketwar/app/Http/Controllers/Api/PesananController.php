<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PesananResource;
use App\Models\KodePromo;
use App\Models\Konser;
use App\Models\Pesanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    public function index()
    {
        return PesananResource::collection(
            Pesanan::with('kodePromo')->latest()->get()
        );
    }

    public function store(Request $request, Konser $konser): JsonResponse
    {
        $data = $request->validate([
            'nama_pemesan' => ['required', 'string', 'max:100'],
            'email'        => ['required', 'email', 'max:100'],
            'jumlah'       => ['required', 'integer', 'min:1'],
            'kode_promo'   => ['nullable', 'string', 'max:50'],
        ]);

        $kodeInput = strtoupper(trim((string) ($data['kode_promo'] ?? '')));

        $pesanan = DB::transaction(function () use ($konser, $data, $kodeInput) {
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

            $pesanan = Pesanan::create([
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

            return $pesanan->load('kodePromo');
        });

        return (new PesananResource($pesanan))
            ->response()
            ->setStatusCode(201);
    }
}