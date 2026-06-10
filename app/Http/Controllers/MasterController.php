<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBarangRequest;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateBarangRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Barang;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;


class MasterController extends Controller
{
    /**
     * Display master data page
     */
    public function index()
    {
        $categories = Category::withCount('barangs')
            ->withSum('barangs', 'stock')
            ->latest()
            ->get();

        $barangs = Barang::with('category')
            ->latest()
            ->get();

        $users = User::latest()->get();

        return view('master', [
            'categories' => $categories,
            'barangs' => $barangs,
            'users' => $users,
        ]);
    }
    /**
     * Halaman Persediaan
     */
    public function persediaan()
    {
        return view('pages.persediaan');
    }

    /**
     * Get status persediaan
     */
    public function getPersediaanStatus()
    {
        $totalBarang = Barang::count();

        $totalStock = Barang::sum('stock');

        $lowStock = Barang::whereRaw('stock <= minimum_stock')
            ->where('stock', '>', 0)
            ->count();

        $outOfStock = Barang::where('stock', '<=', 0)
            ->count();

        $totalNilaiPersediaan = Barang::selectRaw('SUM(stock * price) as total')
            ->value('total');

        return response()->json([
            'success' => true,
            'data' => [
                'total_barang' => $totalBarang,
                'total_stock' => $totalStock,
                'low_stock' => $lowStock,
                'out_of_stock' => $outOfStock,
                'total_nilai_persediaan' => $totalNilaiPersediaan ?? 0,
            ]
        ]);
    }

    /**
     * Get all categories (API - untuk Alpine.js)
     */
    public function getCategories()
    {
        $categories = Category::withCount('barangs')
            ->withSum('barangs', 'stock')
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'nama' => $category->name,
                    'deskripsi' => $category->description,
                    'jumlah' => $category->barangs_count,
                    'total_stok' => $category->barangs_sum_stock ?? 0,
                    'warna' => $this->getCategoryColor($category->id),
                ];
            });

        return response()->json($categories);
    }

    /**
     * Get all barangs (API - untuk Alpine.js)
     */
    public function getBarangs(Request $request)
    {
        $query = Barang::with('category');

        // Filter by category
        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }
        // Search by code, name, or brand
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        // Filter by stock status
        if ($request->has('stock_status') && $request->stock_status) {
            $status = $request->stock_status;
            if ($status === 'low_stock') {
                $query->whereRaw('stock <= minimum_stock');
            } elseif ($status === 'out_of_stock') {
                $query->where('stock', '<=', 0);
            } elseif ($status === 'available') {
                $query->whereRaw('stock > minimum_stock');
            }
        }

        $barangs = $query->latest()
            ->get()
            ->map(function ($barang) {
                return [
                    'id' => $barang->id,
                    'code' => $barang->code,
                    'name' => $barang->name,
                    'category_id' => $barang->category_id,
                    'category_name' => $barang->category->name,
                    'supplier_id' => $barang->supplier_id,
                    'supplier_name' => $barang->supplier?->name,
                    'brand' => $barang->brand,
                    'stock' => $barang->stock,
                    'minimum_stock' => $barang->minimum_stock,
                    'price' => $barang->price,
                    'stock_status' => $barang->getStockStatus(),
                    'stock_label' => $barang->getStockStatusLabel(),
                    'stock_color' => $barang->getStockStatusColor(),
                ];
            });

        return response()->json($barangs);
    }

    /**
     * Generate Kode Barang Otomatis
     */
    private function generateKodeBarang($categoryId)
    {
        $category = \App\Models\Category::findOrFail($categoryId);
        $catName = strtoupper($category->name);

        // Menentukan Prefix berdasarkan nama kategori
        if (str_contains($catName, 'MOUSEPAD') || str_contains($catName, 'DESKMAT')) {
            $prefix = 'MSD';
        } elseif (str_contains($catName, 'MOUSE')) {
            $prefix = 'MOU';
        } elseif (str_contains($catName, 'KEYBOARD')) {
            $prefix = 'KYB';
        } elseif (str_contains($catName, 'GAMEPAD')) {
            $prefix = 'GMP';
        } elseif (str_contains($catName, 'CHAIR') || str_contains($catName, 'DESK')) {
            $prefix = 'CDK';
        } else {
            // Fallback: Ambil 3 huruf konsonan pertama jika kategori baru
            $konsonan = preg_replace('/[AEIOU\s]/i', '', $catName);
            $prefix = strtoupper(substr($konsonan, 0, 3));
            if (strlen($prefix) < 3) {
                $prefix = strtoupper(substr($catName, 0, 3));
            }
        }

        // Cari barang terakhir yang kodenya diawali prefix tersebut
        $lastBarang = \App\Models\Barang::where('code', 'like', $prefix . '%')
            ->orderBy('code', 'desc')
            ->first();

        // Ekstrak angka dari kode terakhir (mulai dari index ke-3 karena prefix 3 huruf)
        $number = $lastBarang
            ? intval(substr($lastBarang->code, 3)) + 1
            : 1;

        // Gabungkan Prefix + Angka (Format 3 digit, cth: 001, 002)
        return $prefix . str_pad($number, 3, '0', STR_PAD_LEFT);
    }
    /**
     * Get status persediaan barang
     */
    public function getStatus()
    {
        $totalBarang = Barang::count();

        $totalStock = Barang::sum('stock');

        $lowStock = Barang::whereRaw('stock <= minimum_stock')
            ->where('stock', '>', 0)
            ->count();

        $outOfStock = Barang::where('stock', '<=', 0)
            ->count();

        $totalKategori = Category::count();

        $totalNilaiPersediaan = Barang::selectRaw('SUM(stock * price) as total')
            ->value('total');

        return response()->json([
            'success' => true,
            'data' => [
                'total_barang' => $totalBarang,
                'total_stock' => $totalStock,
                'low_stock' => $lowStock,
                'out_of_stock' => $outOfStock,
                'total_kategori' => $totalKategori,
                'total_nilai_persediaan' => $totalNilaiPersediaan ?? 0,
            ]
        ]);
    }

    /**
     * Store new barang
     */
    public function storeBarang(StoreBarangRequest $request)
    {
        try {
            $validated = $request->validated();
            // GENERATE KODE OTOMATIS DISINI
            $kodeBarang = $this->generateKodeBarang($request->category_id);

            // Masukkan kode yang sudah di-generate ke dalam array data yang akan disimpan
            $validated['code'] = $kodeBarang;

            $barang = Barang::create($validated);
            $barang->load('category');

            return response()->json([
                'success' => true,
                'message' => 'Barang berhasil ditambahkan',
                'data' => $barang,
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 500);
        }
    }

    /**
     * Update barang
     */
    public function updateBarang(UpdateBarangRequest $request, $id)
    {
        try {
            $validatedData = $request->validated();
            $barang = Barang::findOrFail($id);

            $barang->update($validatedData);
            $barang->load('category');

            return response()->json([
                'success' => true,
                'message' => 'Barang berhasil diperbarui',
                'data' => $barang,
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors(),
            ], 422);
        }
    }

    /**
     * Store new category
     */
    public function storeCategory(StoreCategoryRequest $request)
    {
        try {
            $validated = $request->validated();

            $category = Category::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil ditambahkan',
                'data' => $category,
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        }
    }
    /**
     * Update category
     */
    public function updateCategory(UpdateCategoryRequest $request, Category $category)
    {
        $validated = $request->validated();

        // 2. Update data langsung menggunakan objek yang sudah di-bind oleh Laravel
        $category->update($validated);

        // 3. Kembalikan response sukses
        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil diperbarui',
            'data'    => $category,
        ]);
    }

    /**
     * Store user baru (Jetstream compatible)
     */
    public function storeUser(Request $request): JsonResponse
    {
        // Validasi: Laravel akan otomatis stop dan return 422 JSON jika gagal
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users'],
            'username' => ['required', 'string', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role'     => ['required', 'in:admin,owner'],
        ], [
            'name.required'      => 'Nama wajib diisi.',
            'email.unique'       => 'Email sudah terdaftar.',
            'username.unique'    => 'Username sudah dipakai.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        try {
            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'username' => $validated['username'],
                'password' => Hash::make($validated['password']),
                'role'     => $validated['role'],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pengguna berhasil ditambahkan',
                'data'    => $user
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan pengguna',
                'error'   => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Update user (Jetstream compatible)
     */
    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            // Abaikan pengecekan unique untuk ID user yang sedang diupdate
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
            // Password bersifat nullable saat update
            'password' => ['nullable', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()],
            'role'     => ['required', 'in:admin,owner'],
        ], [
            'name.required'      => 'Nama wajib diisi.',
            'email.unique'       => 'Email sudah dipakai pengguna lain.',
            'username.unique'    => 'Username sudah dipakai pengguna lain.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        try {
            // Persiapkan data yang akan diupdate
            $updateData = [
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'username' => $validated['username'],
                'role'     => $validated['role'],
            ];

            // Cek apakah password diisi di form edit. Jika diisi, tambahkan ke array update.
            if (!empty($validated['password'])) {
                $updateData['password'] = \Illuminate\Support\Facades\Hash::make($validated['password']);
            }

            // Update user yang sudah di-bind oleh Laravel dari URL {user}
            $user->update($updateData);

            return response()->json([
                'success' => true,
                'message' => 'Data pengguna berhasil diperbarui',
                'data'    => $user
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui pengguna',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete category
     */
    public function deleteCategory(Category $category)
    {
        if ($category->barangs()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori tidak dapat dihapus karena masih memiliki barang',
            ], 422);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil dihapus',
        ]);
    }

    /**
     * Delete barang
     */
    public function deleteBarang(Barang $barang)
    {
        $barang->delete();

        return response()->json([
            'success' => true,
            'message' => 'Barang berhasil dihapus',
        ]);
    }

    /**
     * Delete user
     */
    public function destroyUser(User $user): JsonResponse
    {
        try {
            // Prevent deleting yourself
            if ($user->id === auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak dapat menghapus akun Anda sendiri'
                ], 422);
            }

            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'Pengguna berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus pengguna',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get category color based on ID
     */
    private function getCategoryColor($id)
    {
        $colors = [
            '#0EA5E9', // Sky Blue
            '#10B981', // Emerald
            '#8B5CF6', // Violet
            '#F59E0B', // Amber
            '#EF4444', // Red
        ];

        return $colors[($id - 1) % count($colors)];
    }
}
