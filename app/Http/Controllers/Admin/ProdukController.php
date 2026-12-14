<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ProductCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
     * Menyimpan produk baru + upload gambar ke storage/app/public/products
     */
    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);

        $uploadedPath = null;
        if ($request->hasFile('gambar')) {
            $uploadedPath = $request->file('gambar')->store('products', 'public');
            $validated['gambar'] = $uploadedPath;
        }

        if (!ProductCatalog::createProduct($validated)) {
            $this->deleteLocalImage($uploadedPath);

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
     * Memperbarui data produk + mengganti/menghapus gambar lama bila perlu
     */
    public function update(Request $request, string $key)
    {
        $existing = ProductCatalog::findByKey($key);
        if (!$existing) {
            return redirect()
                ->route('admin.produk.index')
                ->with('error', 'Produk tidak ditemukan di Firebase.');
        }

        $validated = $this->validateProduct($request);
        $oldImage = $existing['gambar'] ?? null;
        $newUploadedPath = null;

        if ($request->hasFile('gambar')) {
            $newUploadedPath = $request->file('gambar')->store('products', 'public');
            $validated['gambar'] = $newUploadedPath;
        } elseif ($request->boolean('hapus_gambar')) {
            $validated['gambar'] = null;
        }

        if (!ProductCatalog::updateProduct($key, $validated)) {
            $this->deleteLocalImage($newUploadedPath);

            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui produk di Firebase.');
        }

        // Hapus file gambar lama jika diganti atau dicentang hapus
        if ($newUploadedPath !== null || $request->boolean('hapus_gambar')) {
            $this->deleteLocalImage($oldImage);
        }

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk "' . $validated['nama'] . '" berhasil diperbarui di Firebase.');
    }

    /**
     * Menghapus produk dari Firebase sekaligus file gambarnya dari storage lokal
     */
    public function destroy(string $key)
    {
        $existing = ProductCatalog::findByKey($key);

        if (!ProductCatalog::deleteProduct($key)) {
            return redirect()
                ->route('admin.produk.index')
                ->with('error', 'Gagal menghapus produk dari Firebase.');
        }

        $this->deleteLocalImage($existing['gambar'] ?? null);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil dihapus dari Firebase.');
    }

    /**
     * Validasi input form produk termasuk file gambar (maksimal 2MB)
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
            'deskripsi'     => ['nullable', 'string', 'max:2000'],
            'gambar'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        unset($validated['gambar']);
        $validated['is_promo'] = $request->boolean('is_promo');
        $validated['is_new'] = $request->boolean('is_new');

        return $validated;
    }

    /**
     * Hapus file gambar lokal di disk public jika ada
     */
    private function deleteLocalImage(?string $path): void
    {
        if (empty($path) || str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}