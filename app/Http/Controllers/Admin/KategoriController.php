<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\ProductCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    /**
     * Menampilkan daftar kategori dari MySQL beserta jumlah produknya di Firebase
     */
    public function index()
    {
        $categories = Category::orderBy('id')->get();
        $products = ProductCatalog::getProducts();

        // Hitung jumlah produk per kategori dari Firebase
        $productCounts = [];
        foreach ($products as $prod) {
            $slug = $prod['kategori_slug'] ?? '';
            $productCounts[$slug] = ($productCounts[$slug] ?? 0) + 1;
        }

        return view('admin.kategori.index', [
            'categories'    => $categories,
            'productCounts' => $productCounts,
        ]);
    }

    /**
     * Menampilkan form tambah kategori baru
     */
    public function create()
    {
        return view('admin.kategori.create', [
            'iconPresets' => $this->getIconPresets(),
        ]);
    }

    /**
     * Menyimpan kategori baru ke tabel MySQL `categories`
     */
    public function store(Request $request)
    {
        $validated = $this->validateCategory($request);

        Category::create($validated);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori "' . $validated['nama'] . '" berhasil disimpan ke MySQL.');
    }

    /**
     * Menampilkan form edit kategori
     */
    public function edit(Category $kategori)
    {
        return view('admin.kategori.edit', [
            'category'    => $kategori,
            'iconPresets' => $this->getIconPresets(),
        ]);
    }

    /**
     * Memperbarui data kategori di MySQL
     */
    public function update(Request $request, Category $kategori)
    {
        $validated = $this->validateCategory($request, $kategori->id);

        $kategori->update($validated);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori "' . $validated['nama'] . '" berhasil diperbarui.');
    }

    /**
     * Menghapus kategori dari MySQL (dicegah jika masih dipakai produk di Firebase)
     */
    public function destroy(Category $kategori)
    {
        $usedCount = count(array_filter(
            ProductCatalog::getProducts(),
            fn($p) => ($p['kategori_slug'] ?? '') === $kategori->slug
        ));

        if ($usedCount > 0) {
            return redirect()
                ->route('admin.kategori.index')
                ->with('error', "Kategori \"{$kategori->nama}\" tidak dapat dihapus karena masih digunakan oleh {$usedCount} produk di Firebase.");
        }

        $kategori->delete();

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori "' . $kategori->nama . '" berhasil dihapus dari MySQL.');
    }

    /**
     * Validasi & normalisasi slug otomatis untuk store & update
     */
    private function validateCategory(Request $request, ?int $ignoreId = null): array
    {
        $rawSlug = $request->filled('slug') ? $request->input('slug') : $request->input('nama');
        $request->merge(['slug' => Str::slug((string) $rawSlug)]);

        return $request->validate([
            'nama'      => ['required', 'string', 'max:100'],
            'slug'      => ['required', 'string', 'max:100', 'alpha_dash', Rule::unique('categories', 'slug')->ignore($ignoreId)],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'icon_path' => ['required', 'string', 'max:1000'],
        ]);
    }

    /**
     * Daftar preset path SVG (Heroicons) agar mudah dipilih di form Admin
     */
    private function getIconPresets(): array
    {
        return [
            'Tas / Apparel'      => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z',
            'Buku / Modul'       => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
            'Tag / Aksesoris'    => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z',
            'Tiket / Event'      => 'M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z',
            'Laptop / Teknologi' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
            'Pensil / ATK'       => 'M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z',
        ];
    }
}