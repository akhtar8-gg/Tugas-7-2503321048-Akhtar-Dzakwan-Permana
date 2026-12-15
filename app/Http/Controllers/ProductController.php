<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    private array $categories = [
        'Arduino',
        'ESP32 & IoT',
        'Raspberry Pi & Mini PC',
        'STM32 & ARM',
        'Sensors & Modules',
        'Starter Kits',
    ];

    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori') && $request->kategori !== 'Semua') {
            $kategori = $request->kategori;
            $brandKeywords = [
                'Arduino' => 'Arduino',
                'Raspberry Pi & Mini PC' => 'Raspberry Pi',
                'ESP32 & IoT' => 'ESP32',
            ];

            $query->where(function ($q) use ($kategori, $brandKeywords) {
                $q->where('kategori', $kategori);
                if (isset($brandKeywords[$kategori])) {
                    $q->orWhere('nama_produk', 'like', "%{$brandKeywords[$kategori]}%");
                }
            });
        }

        $products = $query->latest('id')
            ->paginate(12)
            ->withQueryString();
        $categories = $this->categories;

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = $this->categories;
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku' => 'required|string|max:50|unique:products,sku',
            'nama_produk' => 'required|string|max:150',
            'kategori' => 'required|string|max:50',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'gambar_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,avif,gif|max:4096',
            'gambar_url' => 'nullable|url|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        if ($request->hasFile('gambar_file')) {
            $validated['gambar_url'] = $request->file('gambar_file')->store('products', 'public');
        }

        unset($validated['gambar_file']);

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produk baru berhasil ditambahkan ke etalase.');
    }

    public function edit(Product $product)
    {
        $categories = $this->categories;
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'sku' => 'required|string|max:50|unique:products,sku,' . $product->id,
            'nama_produk' => 'required|string|max:150',
            'kategori' => 'required|string|max:50',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'gambar_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,avif,gif|max:4096',
            'gambar_url' => 'nullable|url|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $imagePath = $product->gambar_url;

        if ($request->boolean('hapus_gambar')) {
            $this->deleteLocalImage($product->gambar_url);
            $imagePath = null;
        }

        if ($request->hasFile('gambar_file')) {
            $this->deleteLocalImage($product->gambar_url);
            $imagePath = $request->file('gambar_file')->store('products', 'public');
        } elseif ($request->filled('gambar_url')) {
            $this->deleteLocalImage($product->gambar_url);
            $imagePath = $request->gambar_url;
        }

        $validated['gambar_url'] = $imagePath;
        unset($validated['gambar_file']);

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Perubahan produk berhasil disimpan.');
    }

    public function destroy(Product $product)
    {
        $this->deleteLocalImage($product->gambar_url);
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk telah dihapus dari etalase.');
    }

    private function deleteLocalImage(?string $path): void
    {
        if (
            $path &&
            !str_starts_with($path, 'http://') &&
            !str_starts_with($path, 'https://') &&
            !str_starts_with($path, 'images/')
        ) {
            Storage::disk('public')->delete($path);
        }
    }
}