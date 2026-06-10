<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\LaporanExport;
use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\Category;
use Carbon\Carbon;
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
     * Get Categories API
     */
    public function categories()
    {
        return response()->json(
            Category::select('id', 'name')
                ->orderBy('name')
                ->get()
        );
    }

    /**
     * Generate Report Data
     */
    public function getData(Request $request)
    {
        try {
            $dateFrom = $request->date_from;
            $dateTo = $request->date_to;
            $category = $request->category;

            // Get report rows
            $rows = $this->getReportRows($dateFrom, $dateTo, $category);

            // Calculate stats
            $stats = $this->calculateStats($rows, $dateFrom, $dateTo, $category);

            // Get chart data
            $chartData = $this->getChartData($dateFrom, $dateTo);

            return response()->json([
                'success' => true,
                'data' => [
                    'rows' => $rows,
                    'stats' => $stats,
                    'chart' => $chartData,
                ]
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    /**
     * Get Report Rows
     */
    private function getReportRows($dateFrom, $dateTo, $category = null)
    {
        $barangQuery = Barang::with('category');

        if ($category !== 'all') {
            $barangQuery->where('category_id', $category);
        }

        $barangs = $barangQuery->get();
        $rows = [];

        foreach ($barangs as $barang) {
            $masuk = BarangMasuk::where('item_id', $barang->id)
                ->whereBetween('created_at', [$dateFrom, $dateTo])
                ->sum('quantity');

            $keluar = BarangKeluar::where('item_id', $barang->id)
                ->whereBetween('created_at', [$dateFrom, $dateTo])
                ->sum('quantity');

            $stokAwal = $barang->stock - $masuk + $keluar;
            $stokAkhir = $barang->stock;

            $rows[] = [
                'nama_barang' => $barang->name,
                'kategori' => $barang->category->name ?? '-',
                'stok_awal' => $stokAwal,
                'masuk' => $masuk,
                'keluar' => $keluar,
                'stok_akhir' => $stokAkhir,
                'selisih' => $stokAkhir - $stokAwal,
            ];
        }

        return $rows;
    }

    /**
     * Calculate Stats
     */
    private function calculateStats($rows, $dateFrom, $dateTo, $category = null)
    {
        $totalMasuk = collect($rows)->sum('masuk');
        $totalKeluar = collect($rows)->sum('keluar');
        $totalStok = collect($rows)->sum('stok_akhir');
        $totalTransaksi = $this->getTotalTransaksi($dateFrom, $dateTo, $category);

        return [
            [
                'title' => 'Total Transaksi',
                'value' => number_format($totalTransaksi),
                'icon' => 'chart',
                'color' => '#0EA5E9',
                'bg' => 'rgba(14,165,233,0.1)',
            ],
            [
                'title' => 'Total Masuk',
                'value' => number_format($totalMasuk),
                'icon' => 'up',
                'color' => '#10B981',
                'bg' => 'rgba(16,185,129,0.1)',
            ],
            [
                'title' => 'Total Keluar',
                'value' => number_format($totalKeluar),
                'icon' => 'trending',
                'color' => '#F59E0B',
                'bg' => 'rgba(245,158,11,0.1)',
            ],
            [
                'title' => 'Total Stok',
                'value' => number_format($totalStok),
                'icon' => 'package',
                'color' => '#8B5CF6',
                'bg' => 'rgba(139,92,246,0.1)',
            ],
        ];
    }

    /**
     * Get Total Transaksi
     * Calculate total transactions from both BarangMasuk and BarangKeluar
     */
    private function getTotalTransaksi($dateFrom, $dateTo, $category = null)
    {
        // Query BarangMasuk
        $queryMasuk = BarangMasuk::whereBetween('created_at', [$dateFrom, $dateTo]);

        if ($category && $category !== 'all') {
            $queryMasuk->whereHas('barang', function ($q) use ($category) {
                $q->where('category_id', $category);
            });
        }

        $totalMasuk = $queryMasuk->count();

        // Query BarangKeluar
        $queryKeluar = BarangKeluar::whereBetween('created_at', [$dateFrom, $dateTo]);

        if ($category && $category !== 'all') {
            $queryKeluar->whereHas('barang', function ($q) use ($category) {
                $q->where('category_id', $category);
            });
        }

        $totalKeluar = $queryKeluar->count();

        return $totalMasuk + $totalKeluar;
    }

    /**
     * Get Chart Data
     */
    private function getChartData($dateFrom, $dateTo)
    {
        $datePeriod = collect();
        $start = Carbon::parse($dateFrom);
        $end = Carbon::parse($dateTo);

        while ($start <= $end) {
            $datePeriod->push($start->format('Y-m-d'));
            $start->addDay();
        }

        $chartMasuk = [];
        $chartKeluar = [];

        foreach ($datePeriod as $date) {
            $chartMasuk[] = BarangMasuk::whereDate('created_at', $date)
                ->sum('quantity');

            $chartKeluar[] = BarangKeluar::whereDate('created_at', $date)
                ->sum('quantity');
        }

        return [
            'labels' => $datePeriod,
            'masuk' => $chartMasuk,
            'keluar' => $chartKeluar,
        ];
    }

    /**
     * Export to Excel
     */
    public function exportExcel(Request $request)
    {
        try {
            $dateFrom = $request->date_from;
            $dateTo = $request->date_to;
            $category = $request->category;

            $rows = $this->getReportRows($dateFrom, $dateTo, $category);

            // Format data untuk Excel
            $excelData = array_map(function ($row, $index) {
                return [
                    $index + 1,
                    $row['nama_barang'],
                    $row['kategori'],
                    $row['stok_awal'],
                    $row['masuk'],
                    $row['keluar'],
                    $row['stok_akhir'],
                    $row['selisih'],
                ];
            }, $rows, array_keys($rows));

            $filename = 'Laporan_' . date('d-m-Y_H-i-s') . '.xlsx';

            return Excel::download(
                new LaporanExport($excelData, $dateFrom, $dateTo),
                $filename
            );
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal export Excel: ' . $th->getMessage(),
            ], 500);
        }
    }
}
