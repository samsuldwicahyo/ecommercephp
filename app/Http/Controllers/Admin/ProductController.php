<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order; // TAMBAHKAN INI
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Category filter
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Stock filter
        if ($request->filled('stock')) {
            if ($request->stock === 'available') {
                $query->where('stock', '>', 5);
            } elseif ($request->stock === 'low') {
                $query->whereBetween('stock', [1, 5]);
            } elseif ($request->stock === 'out') {
                $query->where('stock', 0);
            }
        }

        $products = $query->latest()->paginate(10)->withQueryString();

        // Top stat cards
        $activeProducts = Product::where('status', 'Published')->count();
        $inactiveProducts = Product::where('status', 'Inactive')->count();
        $lowStockProducts = Product::where('stock', '<=', 5)->count();
        $totalProducts = Product::count();
        
        // AMBIL DATA SALES (Gunakan status 'completed' atau 'Paid' sesuai logic aplikasi Anda)
        $totalSales = Order::whereIn('status', ['completed', 'Paid', 'Paid Status'])->sum('total_price');
        $totalOrders = Order::count(); // Tambahan jika dibutuhkan di header admin
        $totalUsers = User::count();

        return view('admin.products.index', compact(
            'products',
            'activeProducts',
            'inactiveProducts',
            'lowStockProducts',
            'totalProducts',
            'totalSales', // VARIABEL INI SEKARANG SUDAH ADA
            'totalOrders',
            'totalUsers'
        ));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'stock' => 'required|numeric|min:0',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:3072',
            'variants' => 'nullable|array|max:10',
            'variants.*.size' => 'required_with:variants|string|max:50',
            'variants.*.price' => 'required_with:variants|string',
            'base_price' => 'nullable|string',
        ]);

        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $imagePaths[] = $img->store('products', 'public');
            }
        }

        Product::create([
            'name' => $request->name,
            'slug' => $this->makeSlug($request->name),
            'sku' => $request->sku,
            'tags' => $request->tags,
            'description' => $request->description,
            'images' => $imagePaths,
            'variant' => $request->variant,
            'variant_value' => $request->variant_value,
            'stock' => $request->stock,
            'variants' => $this->cleanVariants($request->variants),
            'base_price' => $this->cleanPrice($request->base_price),
            'discount_price' => 0,
            'vendor' => $request->vendor,
            'category' => $request->category,
            'collection' => $request->collection,
            'status' => $request->status ?? 'Draft',
            'top_notes' => $request->top_notes,
            'middle_notes' => $request->middle_notes,
            'base_notes' => $request->base_notes,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        // Menggunakan view yang sama dengan create, pastikan di blade handle mode edit
        return view('admin.products.create', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'stock' => 'required|numeric|min:0',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:3072',
            'delete_images' => 'nullable|array',
        ]);

        $images = $product->images ?? [];

        // Hapus Gambar
        if ($request->filled('delete_images')) {
            foreach ($request->delete_images as $img) {
                Storage::disk('public')->delete($img);
                $images = array_values(array_diff($images, [$img]));
            }
        }

        // Tambah Gambar Baru
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $images[] = $img->store('products', 'public');
            }
        }

        $product->update([
            'name' => $request->name,
            'slug' => $this->makeSlug($request->name, $product->id),
            'sku' => $request->sku,
            'tags' => $request->tags,
            'description' => $request->description,
            'images' => $images,
            'stock' => $request->stock,
            'variants' => $this->cleanVariants($request->variants),
            'base_price' => $this->cleanPrice($request->base_price),
            'vendor' => $request->vendor,
            'category' => $request->category,
            'collection' => $request->collection,
            'status' => $request->status,
            'top_notes' => $request->top_notes,
            'middle_notes' => $request->middle_notes,
            'base_notes' => $request->base_notes,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        foreach ($product->images ?? [] as $img) {
            Storage::disk('public')->delete($img);
        }
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus!');
    }

    /* ================= HELPERS ================= */

    private function cleanPrice($value)
    {
        if (!$value) return 0;
        // Menghapus titik (separator ribuan) agar bisa disimpan sebagai integer
        return (int) str_replace('.', '', $value);
    }

    private function cleanVariants($variants)
    {
        if (!$variants) return [];

        return collect($variants)->map(function ($v) {
            return [
                'size' => trim($v['size'] ?? ''),
                'price' => $this->cleanPrice($v['price'] ?? 0),
            ];
        })->toArray();
    }

    private function makeSlug($name, $ignoreId = null)
    {
        $slug = Str::slug($name);
        $original = $slug;
        $count = 1;

        while (
            Product::where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $original . '-' . $count++;
        }

        return $slug;
    }
}