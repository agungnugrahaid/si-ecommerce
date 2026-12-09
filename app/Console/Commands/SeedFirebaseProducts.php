<?php

namespace App\Console\Commands;

use App\Services\ProductCatalog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class SeedFirebaseProducts extends Command
{
    /**
     * Nama perintah Artisan yang dijalankan di terminal.
     *
     * @var string
     */
    protected $signature = 'firebase:seed-products';

    /**
     * Deskripsi perintah pada daftar php artisan list.
     *
     * @var string
     */
    protected $description = 'Mengunggah 15 data produk awal SI UMBY ke 
    Firebase Realtime Database';

    /**
     * Eksekusi pengiriman data produk ke Cloud Firebase.
     */
    public function handle(): int
    {
        $databaseUrl = rtrim((string) config('services.firebase.database_url'), '/');

        if (empty($databaseUrl)) {
            $this->error('FIREBASE_DATABASE_URL belum diatur di .env! Pastikan 
            sudah menjalankan 
            php artisan config:clear.');
            return self::FAILURE;
        }

        // Ambil daftar 15 produk awal
        $products = method_exists(ProductCatalog::class, 'getDefaultProducts')
            ? ProductCatalog::getDefaultProducts()
            : ProductCatalog::getProducts();

        // Gunakan key string (prod_01 s/d prod_15) agar tersimpan rapi sebagai JSON Object 
        // di Firebase
        $payload = [];
        foreach ($products as $product) {
            $key = 'prod_' . str_pad((string) $product['id'], 2, '0', STR_PAD_LEFT);
            $payload[$key] = $product;
        }

        $this->info("Mengirim data ke Firebase: {$databaseUrl}/products.json ...");

        $response = Http::timeout(15)->put("{$databaseUrl}/products.json", $payload);

        if ($response->failed()) {
            $this->error('Gagal mengunggah data! Status HTTP: ' . $response->status());
            $this->line('Respons Firebase: ' . $response->body());
            $this->warn('Pastikan Security Rules di Firebase Realtime Database berada pada 
            Test Mode (.write: true).');
            return self::FAILURE;
        }

        $this->info('Berhasil! Sebanyak ' . count($payload) . ' produk resmi SI UMBY telah 
        tersimpan di Firebase.');
        return self::SUCCESS;
    }
}