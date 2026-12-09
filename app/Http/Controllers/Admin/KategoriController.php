<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\ProductCatalog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    /**
     * Daftar seluruh kategori (MySQL) beserta jumlah produk di Firebase.
     */
    public function index()
    {
        $categories = Category::orderBy('urutan')->orderBy('id')->get();

        $counts = collect(ProductCatalog::getProducts())
            ->countBy('kategori_slug');

        return view('admin.kategori.index', [
            'categories' => $categories,
            'counts' => $counts,
        ]);
    }

    public function create()
    {
        return view('admin.kategori.create', [
            'nextOrder' => (int) Category::max('urutan') + 1,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'slug' => ['required', 'string', 'max:50', 'alpha_dash:ascii', 'unique:categories,slug'],
            'nama' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'icon_path' => ['nullable', 'string', 'max:2000'],
            'urutan' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['slug'] = strtolower($validated['slug']);
        $validated['urutan'] ??= (int) Category::max('urutan') + 1;

        Category::create($validated);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori "' . $validated['nama'] . '" berhasil ditambahkan.');
    }

    public function edit(Category $kategori)
    {
        return view('admin.kategori.edit', ['category' => $kategori]);
    }

    /**
     * Slug tidak dapat diubah: produk di Firebase merujuk kategori lewat slug.
     */
    public function update(Request $request, Category $kategori)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'icon_path' => ['nullable', 'string', 'max:2000'],
            'urutan' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['urutan'] ??= $kategori->urutan;

        $kategori->update($validated);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori "' . $kategori->nama . '" berhasil diperbarui.');
    }

    public function destroy(Category $kategori)
    {
        $used = collect(ProductCatalog::getProducts())
            ->where('kategori_slug', $kategori->slug)
            ->count();

        if ($used > 0) {
            return redirect()
                ->route('admin.kategori.index')
                ->with('error', "Kategori \"{$kategori->nama}\" masih dipakai {$used} produk. Pindahkan atau hapus produknya terlebih dahulu.");
        }

        $nama = $kategori->nama;
        $kategori->delete();

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori "' . $nama . '" berhasil dihapus.');
    }
}
