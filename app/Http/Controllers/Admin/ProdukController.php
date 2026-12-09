<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ProductCatalog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProdukController extends Controller
{
    /**
     * Menampilkan daftar seluruh produk dari Firebase di AdminLTE
     */
    public function index()
    {
        $products = ProductCatalog::getProducts();

        return view('admin.produk.index', [
            'products' => $products,
        ]);
    }

    /**
     * Menampilkan form tambah produk baru
     */
    public function create()
    {
        return view('admin.produk.create', [
            'categories' => ProductCatalog::getCategories(),
        ]);
    }

    /**
     * Menyimpan produk baru ke Firebase Realtime Database
     */
    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);

        if (!ProductCatalog::createProduct($validated)) {
            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan produk ke Firebase. Periksa koneksi internet atau URL Firebase.');
        }

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk "' . $validated['nama'] . '" berhasil ditambahkan ke Firebase.');
    }

    /**
     * Menampilkan form edit produk berdasarkan firebase_key (misal: prod_01)
     */
    public function edit(string $key)
    {
        $product = ProductCatalog::findByKey($key);

        if (!$product) {
            return redirect()
                ->route('admin.produk.index')
                ->with('error', 'Produk tidak ditemukan di Firebase.');
        }

        return view('admin.produk.edit', [
            'product'    => $product,
            'categories' => ProductCatalog::getCategories(),
        ]);
    }

    /**
     * Memperbarui data produk di Firebase Realtime Database
     */
    public function update(Request $request, string $key)
    {
        $validated = $this->validateProduct($request);

        if (!ProductCatalog::updateProduct($key, $validated)) {
            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui produk di Firebase.');
        }

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk "' . $validated['nama'] . '" berhasil diperbarui di Firebase.');
    }

    /**
     * Menghapus produk dari Firebase Realtime Database
     */
    public function destroy(string $key)
    {
        if (!ProductCatalog::deleteProduct($key)) {
            return redirect()
                ->route('admin.produk.index')
                ->with('error', 'Gagal menghapus produk dari Firebase.');
        }

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil dihapus dari Firebase.');
    }

    /**
     * Validasi input form produk agar seragam untuk tambah & edit
     */
    private function validateProduct(Request $request): array
    {
        $validSlugs = array_column(ProductCatalog::getCategories(), 'slug');

        $validated = $request->validate([
            'nama'          => ['required', 'string', 'max:150'],
            'kategori_slug' => ['required', 'string', Rule::in($validSlugs)],
            'harga'         => ['required', 'integer', 'min:0'],
            'harga_asli'    => ['nullable', 'integer', 'min:0'],
            'sisa_stok'     => ['required', 'integer', 'min:0'],
            'tag'           => ['nullable', 'string', 'max:50'],
        ]);

        $validated['is_promo'] = $request->boolean('is_promo');
        $validated['is_new'] = $request->boolean('is_new');

        return $validated;
    }
}