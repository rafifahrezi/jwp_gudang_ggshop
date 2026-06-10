<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barangs = Barang::with('category', 'supplier')->paginate(10);
        return view('barang.index', compact('barangs'));
    }

    // Get barang by category
    public function byCategory($categoryId)
    {
        $barangs = Barang::byCategory($categoryId)->paginate(10);
        return view('barang.index', compact('barangs'));
    }
    // Get low stock items
    public function lowStock()
    {
        $barangs = Barang::lowStock()->paginate(10);
        return view('barang.low-stock', compact('barangs'));
    }

    // Search barang
    public function search($query)
    {
        $barangs = Barang::search($query)->paginate(10);
        return view('barang.index', compact('barangs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'code' => 'required|string|max:50|unique:barangs',
            'name' => 'required|string|max:150',
            'price' => 'required|string|max:20',
            'brand' => 'nullable|string|max:100',
            'stock' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
        ]);

        Barang::create($validated);

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'code' => 'required|string|max:50|unique:barangs,code,' . $barang->id,
            'name' => 'required|string|max:150',
            'price' => 'required|string|max:20',
            'brand' => 'nullable|string|max:100',
            'stock' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
        ]);

        $barang->update($validated);

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil dihapus');
    }
}
