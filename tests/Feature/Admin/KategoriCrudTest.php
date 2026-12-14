<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\User;
use App\Services\ProductCatalog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class KategoriCrudTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function fakeFirebase(array $products = []): void
    {
        config(['services.firebase.database_url' => 'https://fake-firebase.test']);
        Http::fake(['fake-firebase.test/*' => Http::response($products ?: null, 200)]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin/kategori')->assertRedirect('/login');
    }

    public function test_non_admin_is_forbidden(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($user)->get('/admin/kategori')->assertForbidden();
    }

    public function test_admin_can_list_categories(): void
    {
        $this->fakeFirebase();
        Category::create(['slug' => 'modul', 'nama' => 'Buku & Modul', 'icon_path' => 'M0 0']);

        $this->actingAs($this->admin())
            ->get('/admin/kategori')
            ->assertOk()
            ->assertSee('Buku &amp; Modul', false);
    }

    public function test_admin_can_create_category_with_auto_slug(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/kategori', [
                'nama' => 'Alat Tulis & Kertas',
                'deskripsi' => 'ATK',
                'icon_path' => 'M0 0h24',
            ])
            ->assertRedirect('/admin/kategori');

        $this->assertDatabaseHas('categories', ['slug' => 'alat-tulis-kertas', 'nama' => 'Alat Tulis & Kertas']);
    }

    public function test_slug_must_be_unique_and_icon_is_required(): void
    {
        Category::create(['slug' => 'event', 'nama' => 'Event', 'icon_path' => 'M0 0']);

        $this->actingAs($this->admin())
            ->post('/admin/kategori', ['slug' => 'event', 'nama' => 'Dobel', 'icon_path' => 'M0 0'])
            ->assertSessionHasErrors('slug');

        $this->actingAs($this->admin())
            ->post('/admin/kategori', ['nama' => 'Tanpa Ikon'])
            ->assertSessionHasErrors('icon_path');
    }

    public function test_admin_can_update_category(): void
    {
        $cat = Category::create(['slug' => 'event', 'nama' => 'Event', 'icon_path' => 'M0 0']);

        $this->actingAs($this->admin())
            ->put("/admin/kategori/{$cat->id}", ['nama' => 'Event Baru', 'slug' => 'event', 'icon_path' => 'M1 1'])
            ->assertRedirect('/admin/kategori');

        $cat->refresh();
        $this->assertSame('Event Baru', $cat->nama);
        $this->assertSame('M1 1', $cat->icon_path);
    }

    public function test_unused_category_can_be_deleted(): void
    {
        $this->fakeFirebase();
        $cat = Category::create(['slug' => 'kosong', 'nama' => 'Kosong', 'icon_path' => 'M0 0']);

        $this->actingAs($this->admin())
            ->delete("/admin/kategori/{$cat->id}")
            ->assertRedirect('/admin/kategori')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('categories', ['slug' => 'kosong']);
    }

    public function test_category_in_use_by_products_cannot_be_deleted(): void
    {
        $this->fakeFirebase([
            'prod_01' => [
                'nama' => 'Hoodie', 'kategori_slug' => 'merchandise', 'harga' => 100000,
            ],
        ]);
        $cat = Category::create(['slug' => 'merchandise', 'nama' => 'Merch', 'icon_path' => 'M0 0']);

        $this->actingAs($this->admin())
            ->delete("/admin/kategori/{$cat->id}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['slug' => 'merchandise']);
    }

    public function test_catalog_reads_categories_from_mysql_with_fallback(): void
    {
        $this->assertNotEmpty(ProductCatalog::getCategories());
        $this->assertSame('merchandise', ProductCatalog::getCategories()[0]['slug']);

        Category::create(['slug' => 'baru', 'nama' => 'Baru', 'icon_path' => 'M0 0']);
        $this->assertSame(['baru'], array_column(ProductCatalog::getCategories(), 'slug'));
    }
}
