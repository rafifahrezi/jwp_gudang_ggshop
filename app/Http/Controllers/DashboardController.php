<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    /**
     * API Dashboard Summary
     */
    public function summary()
    {
        $totalBarang = Barang::count();

        $barangMasukHariIni = BarangMasuk::whereDate('created_at', today())
            ->sum('quantity');

        $barangKeluarHariIni = BarangKeluar::whereDate('created_at', today())
            ->sum('quantity');

        $lowStock = Barang::get()
            ->filter(fn($barang) => $barang->getStockStatus() === 'low_stock')
            ->count();

        return response()->json([
            [
                'id' => 1,
                'title' => 'Total Barang',
                'value' => number_format($totalBarang),
                'icon' => 'package',
                'bg' => 'rgba(14,165,233,0.08)',
                'iconColor' => '#0EA5E9',
            ],
            [
                'id' => 2,
                'title' => 'Barang Masuk Hari Ini',
                'value' => number_format($barangMasukHariIni),
                'icon' => 'package-plus',
                'bg' => 'rgba(16,185,129,0.08)',
                'iconColor' => '#10B981',
            ],
            [
                'id' => 3,
                'title' => 'Barang Keluar Hari Ini',
                'value' => number_format($barangKeluarHariIni),
                'icon' => 'package-minus',
                'bg' => 'rgba(245,158,11,0.08)',
                'iconColor' => '#F59E0B',
            ],
            [
                'id' => 4,
                'title' => 'Stok Menipis',
                'value' => number_format($lowStock),
                'icon' => 'alert',
                'bg' => 'rgba(239,68,68,0.08)',
                'iconColor' => '#EF4444',
            ],
        ]);
    }

    /**
     * Low Stock Items
     */
    public function lowStocks()
    {
        $items = Barang::whereColumn('stock', '<=', 'minimum_stock')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($barang) {

                $percentage = 0;

                if ($barang->minimum_stock > 0) {
                    $percentage = ($barang->stock / $barang->minimum_stock) * 100;
                }

                return [
                    'nama' => $barang->name,
                    'stok' => $barang->stock,
                    'min' => $barang->minimum_stock,
                    'unit' => 'pcs',
                    'pct' => round($percentage),
                ];
            });

        return response()->json($items);
    }

    public function chartData()
    {
        $dates = collect();

        for ($i = 6; $i >= 0; $i--) {
            $dates->push(
                Carbon::now()
                    ->subDays($i)
                    ->format('Y-m-d')
            );
        }

        /**
         * Barang Masuk
         */
        $barangMasuk = BarangMasuk::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(quantity) as total')
        )
            ->whereDate('created_at', '>=', now()->subDays(6))
            ->groupBy('date')
            ->pluck('total', 'date');

        /**
         * Barang Keluar
         */
        $barangKeluar = BarangKeluar::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(quantity) as total')
        )
            ->whereDate('created_at', '>=', now()->subDays(6))
            ->groupBy('date')
            ->pluck('total', 'date');

        $labels = [];
        $masukData = [];
        $keluarData = [];

        foreach ($dates as $date) {

            $carbonDate = Carbon::parse($date);

            $labels[] = $carbonDate->translatedFormat('D');

            $masukData[] = (int) ($barangMasuk[$date] ?? 0);

            $keluarData[] = (int) ($barangKeluar[$date] ?? 0);
        }

        return response()->json([
            'labels' => $labels,

            'datasets' => [

                [
                    'label' => 'Barang Masuk',
                    'data' => $masukData,
                    'borderColor' => '#0EA5E9',
                    'backgroundColor' => 'rgba(14,165,233,0.1)',
                ],

                [
                    'label' => 'Barang Keluar',
                    'data' => $keluarData,
                    'borderColor' => '#10B981',
                    'backgroundColor' => 'rgba(16,185,129,0.1)',
                ],
            ]
        ]);
    }

    /**
     * Recent Transactions
     */
    public function recentTransactions()
    {
        $masuk = BarangMasuk::with('barang.category')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => 'MSK-' . $item->id,
                    'barang' => $item->barang->name,
                    'kategori' => $item->barang->category->name ?? '-',
                    'tipe' => 'masuk',
                    'qty' => $item->quantity,
                    'tanggal' => $item->created_at->format('d M Y'),
                    'status' => 'Selesai',
                ];
            });

        $keluar = BarangKeluar::with('barang.category')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => 'KLR-' . $item->id,
                    'barang' => $item->barang->name,
                    'kategori' => $item->barang->category->name ?? '-',
                    'tipe' => 'keluar',
                    'qty' => $item->quantity,
                    'tanggal' => $item->created_at->format('d M Y'),
                    'status' => 'Selesai',
                ];
            });

        $transactions = $masuk
            ->concat($keluar)
            ->sortByDesc('tanggal')
            ->take(5)
            ->values();

        return response()->json($transactions);
    }
}
