<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $daftarPesanan = $this->pesananTerfilter($request)->latest()->get();

        $totalPesanan = $daftarPesanan->count();
        $pendapatan = $daftarPesanan
            ->where('status', Pesanan::LUNAS)
            ->sum('total');

        $perStatus = $daftarPesanan->countBy('status');

        // Grafik jumlah tiket terjual per konser (hanya pesanan lunas)
        $grafikKonser = $daftarPesanan
            ->where('status', Pesanan::LUNAS)
            ->groupBy(fn ($pesanan) => $pesanan->konser->nama)
            ->map(fn ($pesanan) => $pesanan->sum('jumlah'));

        // Grafik jumlah pesanan berdasarkan status
        $grafikStatus = $perStatus;

        return view('laporan', compact(
            'daftarPesanan',
            'totalPesanan',
            'pendapatan',
            'perStatus',
            'grafikKonser',
            'grafikStatus'
        ));
    }

    public function pdf(Request $request)
    {
        $daftarPesanan = $this->pesananTerfilter($request)->latest()->get();
        $pendapatan = $daftarPesanan
            ->where('status', Pesanan::LUNAS)
            ->sum('total');

        $pdf = Pdf::loadView('laporan-pdf', compact('daftarPesanan', 'pendapatan'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('laporan-pesanan.pdf');
    }

    public function export(Request $request)
    {
        $daftarPesanan = $this->pesananTerfilter($request)->latest()->get();

        return response()->streamDownload(function () use ($daftarPesanan) {
            $handle = fopen('php://output', 'w');

            // BOM agar CSV terbaca dengan benar oleh Microsoft Excel
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No',
                'Nama Pemesan',
                'Email',
                'Konser',
                'Tanggal Pesan',
                'Jumlah Tiket',
                'Kode Promo',
                'Potongan',
                'Total Bayar',
                'Status',
            ]);

            foreach ($daftarPesanan as $index => $pesanan) {
                fputcsv($handle, [
                    $index + 1,
                    $pesanan->nama_pemesan,
                    $pesanan->email,
                    $pesanan->konser->nama,
                    $pesanan->created_at->format('d-m-Y H:i'),
                    $pesanan->jumlah,
                    $pesanan->kodePromo?->kode ?? '-',
                    $pesanan->potongan_harga ?? 0,
                    $pesanan->total,
                    $pesanan->status,
                ]);
            }

            fclose($handle);
        }, 'laporan-penjualan.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function pesananTerfilter(Request $request): Builder
    {
        return Pesanan::with(['konser', 'kodePromo'])
            ->when($request->query('status'), function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->query('dari'), function ($query, $dari) {
                $query->whereDate('created_at', '>=', $dari);
            })
            ->when($request->query('sampai'), function ($query, $sampai) {
                $query->whereDate('created_at', '<=', $sampai);
            });
    }
}
