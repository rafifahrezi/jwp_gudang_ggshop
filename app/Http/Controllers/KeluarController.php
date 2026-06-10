<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\BarangKeluar;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class KeluarController extends Controller
{
    /**
     * Display barang keluar page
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

        // History Barang Keluar
        $barangKeluarHistory = BarangKeluar::with([
            'barang:id,name,price',
            'user:id,name'
        ])
            ->latest()
            ->get()
            ->map(function ($item) {
                return [
                    'id' => 'BK-' . str_pad($item->id, 3, '0', STR_PAD_LEFT),
                    'barang' => $item->barang->name ?? 'Barang Dihapus',
                    'qty' => $item->quantity,
                    'tanggal' => $item->tanggal_keluar->format('d M Y'),
                    'penerima' => $item->penerima,
                    'operator' => $item->user->name ?? 'System',
                ];
            });

        return view('pages.keluar', compact(
            'barangs',
            'barangKeluarHistory'
        ));
    }

    /**
     * Get barang keluar data (API)
     */
    public function getData(): JsonResponse
    {
        try {
            $barangKeluarHistory = BarangKeluar::with([
                'barang:id,name,price',
                'user:id,name'
            ])
                ->latest()
                ->get()
                ->map(function ($item) {
                    return [
                        'id' => 'BK-' . str_pad($item->id, 3, '0', STR_PAD_LEFT),
                        'barang' => $item->barang->name ?? 'Barang Dihapus',
                        'qty' => $item->quantity,
                        'tanggal' => $item->tanggal_keluar->format('d M Y'),
                        'penerima' => $item->penerima,
                        'operator' => $item->user->name ?? 'System',
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $barangKeluarHistory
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
     * Store barang keluar
     */
    public function store(Request $request): JsonResponse
    {
        try {

            $validated = $request->validate([
                'item_id' => 'required|exists:barangs,id',
                'quantity' => 'required|integer|min:1',
                'tanggal_keluar' => 'required|date',
                'penerima' => 'required|string|max:255',
                'note' => 'nullable|string|max:500',
            ]);

            DB::transaction(function () use ($validated) {
                $barang = Barang::findOrFail($validated['item_id']);
                // Validasi stok
                if ($barang->stock < $validated['quantity']) {
                    throw new \Exception('Stok barang tidak mencukupi');
                }
                BarangKeluar::create([
                    'item_id' => $validated['item_id'],
                    'user_id' => auth()->id(),
                    'quantity' => $validated['quantity'],
                    'tanggal_keluar' => $validated['tanggal_keluar'],
                    'penerima' => $validated['penerima'],
                    'note' => $validated['note'] ?? null,
                ]);

                $barang->decrement('stock', $validated['quantity']);
            });

            return response()->json([
                'success' => true,
                'message' => 'Barang keluar berhasil disimpan!'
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
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
