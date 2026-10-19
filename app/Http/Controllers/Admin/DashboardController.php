<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ProductCatalog;

class DashboardController extends Controller
{
    /**
     * Menampilkan Halaman Dashboard Admin & Ringkasan Toko
     */
    public function index()
    {
        $products = ProductCatalog::getProducts();
        $categories = ProductCatalog::getCategories();

        // Agregasi data statistik untuk kartu small-box
        $totalProduk   = count($products);
        $totalKategori = count($categories);
        $totalPromo    = count(array_filter($products, fn($p) => !empty($p['is_promo'])));
        $stokMenipis   = count(array_filter($products, fn($p) => $p['sisa_stok'] <= 10));

        return view('admin.dashboard', [
            'totalProduk'    => $totalProduk,
            'totalKategori'  => $totalKategori,
            'totalPromo'     => $totalPromo,
            'stokMenipis'    => $stokMenipis,
            'recentProducts' => array_slice($products, 0, 5),
        ]);
    }
}