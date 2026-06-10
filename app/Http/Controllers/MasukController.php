<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MasukController extends Controller
{
    /**
     * Display barang masuk page
     */
    public function index()
    {
        // Dropdown Barang
        $barangs = Barang::with('category:id,name')
            ->select(
                'id',
                'code',
                'name',
                'category_id',
                'price',
                'stock',
                'minimum_stock',
                'brand'
            )
            ->get()
            ->map(function ($barang) {
                return [
                    'id' => $barang->id,
                    'code' => $barang->code,
                    'name' => $barang->name,
                    'category_name' => $barang->category->name ?? '-',
                    'price' => $barang->price,
                    'stock' => $barang->stock,
                    'minimum_stock' => $barang->minimum_stock,
                    'brand' => $barang->brand,
                ];
            });

        // History Barang Masuk
        $barangMasukHistory = BarangMasuk::with([
            'barang:id,name,price',
            'user:id,name'
        ])
            ->latest()
            ->get()
            ->map(function ($item) {
                return [
                    'id' => 'BM-' . str_pad($item->id, 3, '0', STR_PAD_LEFT),
                    'barang' => $item->barang->name ?? 'Barang Dihapus',
                    'qty' => $item->quantity,
                    'tanggal' => $item->incoming_date->format('d M Y'),
                    'operator' => $item->user->name ?? 'System',
                    'total' => 'Rp ' . number_format(
                        $item->quantity * ($item->barang->price ?? 0),
                        0,
                        ',',
                        '.'
                    ),
                ];
            });

        return view('pages.masuk', compact(
            'barangs',
            'barangMasukHistory'
        ));
    }

    /**
     * Get barang masuk data (API)
     */
    public function getData(): JsonResponse
    {
        try {
            $barangMasukHistory = BarangMasuk::with(['barang:id,name,price', 'user:id,name'])
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($item) {
                    return [
                        'id' => 'BM-' . str_pad($item->id, 3, '0', STR_PAD_LEFT),
                        'barang' => $item->barang->name ?? 'Barang Dihapus',
                        'qty' => $item->quantity,
                        'tanggal' => $item->incoming_date->format('d M Y'),
                        'operator' => $item->user->name ?? 'System',
                        'total' => 'Rp ' . number_format($item->quantity * ($item->barang->price ?? 0), 0, ',', '.')
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $barangMasukHistory
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store barang masuk (API)
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'item_id' => 'required|exists:barangs,id',
                'quantity' => 'required|integer|min:1',
                'incoming_date' => 'required|date',
                'note' => 'nullable|string|max:500',
            ]);

            // Transaction untuk konsistensi data
            DB::transaction(function () use ($validated) {
                // 1. Simpan data barang masuk
                BarangMasuk::create([
                    'item_id' => $validated['item_id'],
                    'user_id' => auth()->id(),
                    'quantity' => $validated['quantity'],
                    'incoming_date' => $validated['incoming_date'],
                    'note' => $validated['note'] ?? null,
                ]);

                // 2. Update stok barang
                $barang = Barang::find($validated['item_id']);
                $barang->increment('stock', $validated['quantity']);
            });

            return response()->json([
                'success' => true,
                'message' => 'Barang berhasil diterima!'
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan barang masuk',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
