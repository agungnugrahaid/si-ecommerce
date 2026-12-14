<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ProductCatalog;

class ProdukController extends Controller
{
    /**
     * Menampilkan Seluruh Katalog Produk Resmi SI UMBY
     */
    public function index(Request $request)
    {
        $products = ProductCatalog::getProducts();
        $categories = ProductCatalog::getCategories();

        // 1. Filter Pencarian Keyword
        $search = $request->query('q');
        if ($search) {
            $products = array_filter($products, function ($p) use ($search) {
                return stripos($p['nama'], $search) !== false || 
                       stripos($p['kategori'], $search) !== false;
            });
        }

        // 2. Filter Kategori (opsional di katalog)
        $kategoriSlug = $request->query('kategori');
        if ($kategoriSlug && $kategoriSlug !== 'all') {
            $products = array_filter($products, fn($p) => $p['kategori_slug'] === $kategoriSlug);
        }

        // 3. Filter Status (Promo / Baru)
        $status = $request->query('status');
        if ($status === 'promo') {
            $products = array_filter($products, fn($p) => $p['is_promo'] === true);
        } elseif ($status === 'baru') {
            $products = array_filter($products, fn($p) => $p['is_new'] === true);
        }

        // 4. Pengurutan (Sorting)
        $sort = $request->query('sort', 'terbaru');
        $products = array_values($products);
        if ($sort === 'termurah') {
            usort($products, fn($a, $b) => $a['harga'] <=> $b['harga']);
        } elseif ($sort === 'termahal') {
            usort($products, fn($a, $b) => $b['harga'] <=> $a['harga']);
        } elseif ($sort === 'terlaris') {
            usort($products, fn($a, $b) => $b['terjual'] <=> $a['terjual']);
        } elseif ($sort === 'rating') {
            usort($products, fn($a, $b) => $b['rating'] <=> $a['rating']);
        }

        return view('produk', [
            'products' => $products,
            'categories' => $categories,
            'search' => $search,
            'currentSort' => $sort,
            'currentKategori' => $kategoriSlug ?? 'all',
            'currentStatus' => $status,
            'totalResults' => count($products),
        ]);
    }

    /**
     * Menampilkan Halaman Detail Satu Produk (by firebase_key atau id numerik)
     */
    public function show(string $key)
    {
        $product = ProductCatalog::findByKeyOrId($key);

        abort_if($product === null, 404, 'Produk tidak ditemukan.');

        // Produk lain di kategori yang sama (maksimal 4)
        $related = array_values(array_filter(
            ProductCatalog::getProducts(),
            fn ($p) => $p['kategori_slug'] === $product['kategori_slug']
                && ($p['firebase_key'] ?? $p['id']) !== ($product['firebase_key'] ?: $product['id'])
        ));
        $related = array_slice($related, 0, 4);

        return view('produk-detail', [
            'product' => $product,
            'related' => $related,
        ]);
    }
}
