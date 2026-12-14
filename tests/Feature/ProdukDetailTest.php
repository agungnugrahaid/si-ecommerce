<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ProdukDetailTest extends TestCase
{
    private function fakeFirebase(): void
    {
        config(['services.firebase.database_url' => 'https://fake-firebase.test']);

        $a = ['id' => 1, 'nama' => 'Hoodie Tes', 'kategori_slug' => 'merchandise', 'kategori' => 'Merchandise & Apparel', 'harga' => 100000, 'sisa_stok' => 5, 'deskripsi' => 'Hoodie hangat'];
        $b = ['id' => 2, 'nama' => 'Kaos Tes', 'kategori_slug' => 'merchandise', 'kategori' => 'Merchandise & Apparel', 'harga' => 50000, 'sisa_stok' => 20];

        Http::fake([
            'fake-firebase.test/products/prod_01.json' => Http::response($a),
            'fake-firebase.test/products.json' => Http::response(['prod_01' => $a, 'prod_02' => $b]),
            'fake-firebase.test/*' => Http::response(null, 404),
        ]);
    }

    public function test_detail_by_firebase_key_shows_product_and_related(): void
    {
        $this->fakeFirebase();

        $this->get('/produk/prod_01')
            ->assertOk()
            ->assertSee('Hoodie Tes')
            ->assertSee('Hoodie hangat')
            ->assertSee('Kaos Tes'); // produk terkait
    }

    public function test_detail_by_numeric_id_works(): void
    {
        $this->fakeFirebase();

        $this->get('/produk/2')->assertOk()->assertSee('Kaos Tes');
    }

    public function test_unknown_product_returns_404(): void
    {
        $this->fakeFirebase();

        $this->get('/produk/prod_99')->assertNotFound();
    }
}
