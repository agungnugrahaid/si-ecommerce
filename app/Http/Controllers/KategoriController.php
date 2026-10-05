<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ProductCatalog;

class KategoriController extends Controller
{
    /**
     * Menampilkan Halaman Kategori Produk dengan Fitur Filter Interaktif
     */
    public function index(Request $request)
    {
        $selectedCategory = $request->query('filter', $request->query('kategori', 'all'));
        $categories = ProductCatalog::getCategories();
        $allProducts = ProductCatalog::getProducts();

        // Hitung jumlah produk tiap kategori
        foreach ($categories as &$cat) {
            $cat['count'] = count(array_filter($allProducts, fn($p) => $p['kategori_slug'] === $cat['slug']));
        }
        unset($cat);

        // Ambil produk terfilter
        $products = ProductCatalog::getByCategory($selectedCategory);

        // Detail kategori yang sedang aktif
        $activeCategory = null;
        if ($selectedCategory !== 'all') {
            foreach ($categories as $cat) {
                if ($cat['slug'] === $selectedCategory) {
                    $activeCategory = $cat;
                    break;
                }
            }
        }

        return view('kategori', [
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'activeCategory' => $activeCategory,
            'products' => $products,
            'totalAll' => count($allProducts),
        ]);
    }
}
