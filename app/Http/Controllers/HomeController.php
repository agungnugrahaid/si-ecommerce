<?php

namespace App\Http\Controllers;

use App\Services\ProductCatalog;

class HomeController extends Controller
{
    /**
     * Menampilkan Halaman Beranda dengan Data Live dari Firebase
     */
    public function index()
    {
        $categories = ProductCatalog::getCategories();
        $allProducts = ProductCatalog::getProducts();

        // Hitung jumlah produk per kategori secara dinamis dari Firebase
        foreach ($categories as &$cat) {
            $cat['count'] = count(array_filter(
                $allProducts,
                fn($p) => $p['kategori_slug'] === $cat['slug']
            ));
        }
        unset($cat);

        // Ambil maksimal 3 produk promo untuk section Promo Beranda
        $promoProducts = array_slice(
            array_values(array_filter($allProducts, fn($p) => 
            !empty($p['is_promo']))),
            0,
            3
        );

        // Ambil maksimal 4 produk terbaru untuk section Produk Terbaru Beranda
        $latestProducts = array_slice(
            array_values(array_filter($allProducts, fn($p) =>
             !empty($p['is_new']))),
            0,
            4
        );

        return view('home', [
            'categories'     => $categories,
            'promoProducts'  => $promoProducts,
            'latestProducts' => $latestProducts,
        ]);
    }
}