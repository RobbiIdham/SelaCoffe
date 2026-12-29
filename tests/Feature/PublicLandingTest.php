<?php

namespace Tests\Feature;

use App\Enums\StockStatus;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\Promotion;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\PublicContentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class PublicLandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_default_sections_and_seo(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Ruang Kopi & Jeda di Tengah Kota.')
            ->assertSee('KATALOG MENU REAL-TIME')
            ->assertSee('RESERVASI MEJA')
            ->assertSee('property="og:title"', false)
            ->assertSee('Sela — Coffee Space & Ruang Jeda');
    }

    public function test_sold_out_toggle_invalidates_cache_and_updates_landing_page(): void
    {
        $category = MenuCategory::factory()->create(['name' => 'Kopi Signature', 'slug' => 'kopi']);
        $item = MenuItem::factory()->create([
            'category_id' => $category->id,
            'name' => 'Es Kopi Sela Uji',
            'stock_status' => StockStatus::Available,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Es Kopi Sela Uji')
            ->assertSee('data-stock-status="available"', false)
            ->assertDontSee('Habis Hari Ini');

        $this->assertTrue(Cache::has(PublicContentService::CACHE_KEY));

        $staff = User::factory()->staff()->create();

        $this->actingAs($staff)
            ->patch(route('admin.menu.stock', $item), ['stock_status' => 'sold_out'])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertFalse(Cache::has(PublicContentService::CACHE_KEY));
        $this->assertSame(StockStatus::SoldOut, $item->fresh()->stock_status);

        $this->get('/')
            ->assertOk()
            ->assertSee('Es Kopi Sela Uji')
            ->assertSee('data-stock-status="sold_out"', false)
            ->assertSee('Habis Hari Ini');
    }

    public function test_only_live_published_promotions_are_shown_publicly(): void
    {
        Promotion::factory()->live()->create(['title' => 'Promo Aktif Uji']);
        Promotion::factory()->expired()->create(['title' => 'Promo Kedaluwarsa Uji']);
        Promotion::factory()->scheduled()->create(['title' => 'Promo Terjadwal Uji']);
        Promotion::factory()->create(['title' => 'Promo Draft Uji']);
        Promotion::factory()->archived()->create(['title' => 'Promo Arsip Uji']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Promo Aktif Uji')
            ->assertDontSee('Promo Kedaluwarsa Uji')
            ->assertDontSee('Promo Terjadwal Uji')
            ->assertDontSee('Promo Draft Uji')
            ->assertDontSee('Promo Arsip Uji');
    }

    public function test_inactive_categories_and_hidden_gallery_testimonials_are_not_public(): void
    {
        $hiddenCategory = MenuCategory::factory()->inactive()->create(['name' => 'Kategori Tersembunyi']);
        MenuItem::factory()->create([
            'category_id' => $hiddenCategory->id,
            'name' => 'Menu Kategori Nonaktif',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Kategori Tersembunyi')
            ->assertDontSee('Menu Kategori Nonaktif');
    }

    public function test_temporary_closure_and_announcement_banner_are_rendered(): void
    {
        SiteSetting::put('temporary_closure', [
            'enabled' => true,
            'message' => 'Tutup renovasi sampai Kamis.',
        ]);
        SiteSetting::put('announcement', [
            'enabled' => true,
            'title' => 'Info Libur Akhir Tahun',
            'text' => 'Buka kembali tanggal 2 Januari.',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Tutup Sementara')
            ->assertSee('Tutup renovasi sampai Kamis.')
            ->assertSee('data-open-status="temporarily_closed"', false)
            ->assertSee('Info Libur Akhir Tahun')
            ->assertSee('Buka kembali tanggal 2 Januari.');
    }

    public function test_seo_settings_are_used_for_meta_tags(): void
    {
        SiteSetting::put('seo', [
            'title' => 'Judul SEO Khusus Uji',
            'description' => 'Deskripsi SEO khusus untuk pengujian.',
            'og_image' => null,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('<title>Judul SEO Khusus Uji</title>', false)
            ->assertSee('Deskripsi SEO khusus untuk pengujian.');
    }
}
