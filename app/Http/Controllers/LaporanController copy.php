<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\LaporanExport;
use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    /**
     * Display laporan page
     */
    public function index()
    {
        return view('pages.laporan');
    }

    /**
     * Get laporan data (API)
     */
    public function getData(Request $request)
    {
        try {
            $dateFrom = $request->get('date_from', '2024-01-01');
            $dateTo = $request->get('date_to', date('Y-m-d'));
            $category = $request->get('category', 'Semua');

            // Simulasi data dari database
            $reportData = $this->generateReportData($dateFrom, $dateTo, $category);

            return response()->json([
                'success' => true,
                'data' => $reportData,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data laporan',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    /**
     * Get stats data (API)
     */
    public function getStats(Request $request)
    {
        try {
            $dateFrom = $request->get('date_from', '2024-01-01');
            $dateTo = $request->get('date_to', date('Y-m-d'));
            $category = $request->get('category', 'Semua');

            $stats = $this->calculateStats($dateFrom, $dateTo, $category);

            return response()->json([
                'success' => true,
                'data' => $stats,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil stats',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export to PDF
     */
    public function exportPDF(Request $request)
    {
        try {
            $dateFrom = $request->get('date_from', '2024-01-01');
            $dateTo = $request->get('date_to', date('Y-m-d'));
            $category = $request->get('category', 'Semua');

            $reportData = $this->generateReportData($dateFrom, $dateTo, $category);

            $pdf = Pdf::loadView('exports.laporan-pdf', [
                'reportData' => $reportData,
                'dateFrom' => $dateFrom,
                'dateTo' => $dateTo,
                'category' => $category,
            ]);

            $filename = 'Laporan_' . date('d-m-Y_H-i-s') . '.pdf';

            return $pdf->download($filename);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal export PDF',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export to Excel
     */
    public function exportExcel(Request $request)
    {
        try {
            $dateFrom = $request->get('date_from', '2024-01-01');
            $dateTo = $request->get('date_to', date('Y-m-d'));
            $category = $request->get('category', 'Semua');

            $reportData = $this->generateReportData($dateFrom, $dateTo, $category);

            // Format data untuk Excel
            $excelData = array_map(function ($row) {
                return [
                    $row['no'],
                    $row['barang'],
                    $row['kategori'],
                    $row['stokAwal'],
                    $row['masuk'],
                    $row['keluar'],
                    $row['stokAkhir'],
                    $row['stokAkhir'] - $row['stokAwal'],
                ];
            }, $reportData);

            $filename = 'Laporan_' . date('d-m-Y_H-i-s') . '.xlsx';

            return Excel::download(
                new LaporanExport($excelData, $dateFrom, $dateTo),
                $filename
            );
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal export Excel',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate report data from database
     */
    private function generateReportData($dateFrom, $dateTo, $category)
    {
        $query = Barang::with('category');

        if ($category !== 'Semua') {
            $query->whereHas('category', function ($q) use ($category) {
                $q->where('name', $category);
            });
        }

        $barangs = $query->get();

        return $barangs->map(function ($barang, $index) use ($dateFrom, $dateTo) {

            $masuk = BarangMasuk::where('barang_id', $barang->id)
                ->whereBetween('created_at', [$dateFrom, $dateTo])
                ->sum('quantity');

            $keluar = BarangKeluar::where('barang_id', $barang->id)
                ->whereBetween('created_at', [$dateFrom, $dateTo])
                ->sum('quantity');

            $stokAwal = $barang->stock - $masuk + $keluar;

            return [
                'no' => $index + 1,
                'barang' => $barang->name,
                'kategori' => $barang->category->name ?? '-',
                'stokAwal' => $stokAwal,
                'masuk' => $masuk,
                'keluar' => $keluar,
                'stokAkhir' => $barang->stock,
            ];
        })->values();
    }

    /**
     * Calculate stats from database
     */
    private function calculateStats($dateFrom, $dateTo, $category)
    {
        // Total Masuk dalam periode
        $queryMasuk = BarangMasuk::whereBetween('incoming_date', [$dateFrom, $dateTo]);

        if ($category !== 'Semua') {
            $queryMasuk->whereHas('barang.category', function ($q) use ($category) {
                $q->where('name', $category);
            });
        }

        $totalMasuk = $queryMasuk->sum('quantity');

        // Total Keluar dalam periode
        $queryKeluar = BarangKeluar::whereBetween('tanggal_keluar', [$dateFrom, $dateTo]);

        if ($category !== 'Semua') {
            $queryKeluar->whereHas('barang.category', function ($q) use ($category) {
                $q->where('name', $category);
            });
        }

        $totalKeluar = $queryKeluar->sum('quantity');

        // Total Transaksi = count dari kedua tabel
        $totalTransaksi = BarangMasuk::whereBetween('created_at', [$dateFrom, $dateTo])
            ->count() +
            BarangKeluar::whereBetween('created_at', [$dateFrom, $dateTo])
            ->count();

        // Item aktif (barang yang ada transaksi)
        $itemAktif = Barang::whereHas('barangMasuk', function ($q) use ($dateFrom, $dateTo) {
            $q->whereBetween('incoming_date', [$dateFrom, $dateTo]);
        })
            ->orWhereHas('barangKeluar', function ($q) use ($dateFrom, $dateTo) {
                $q->whereBetween('tanggal_keluar', [$dateFrom, $dateTo]);
            })
            ->count();

        return [
            [
                'label' => 'Total Transaksi',
                'value' => number_format($totalTransaksi),
                'icon' => 'chart',
                'color' => '#0EA5E9',
                'bg' => 'rgba(14,165,233,0.1)'
            ],
            [
                'label' => 'Total Masuk',
                'value' => number_format($totalMasuk),
                'icon' => 'up',
                'color' => '#10B981',
                'bg' => 'rgba(16,185,129,0.1)'
            ],
            [
                'label' => 'Total Keluar',
                'value' => number_format($totalKeluar),
                'icon' => 'trending',
                'color' => '#F59E0B',
                'bg' => 'rgba(245,158,11,0.1)'
            ],
            [
                'label' => 'Item Aktif',
                'value' => number_format($itemAktif),
                'icon' => 'package',
                'color' => '#8B5CF6',
                'bg' => 'rgba(139,92,246,0.1)'
            ],
        ];
    }
}
