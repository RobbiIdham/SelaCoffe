<?php

namespace Tests\Feature;

use App\Enums\PromotionStatus;
use App\Models\AuditLog;
use App\Models\Gallery;
use App\Models\MediaAsset;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\Promotion;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use App\Services\PublicContentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ContentManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * PNG 1x1 valid tanpa membutuhkan ekstensi GD.
     */
    private function fakePng(string $name = 'foto.png'): UploadedFile
    {
        $bytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        return UploadedFile::fake()->createWithContent($name, $bytes);
    }

    public function test_owner_creates_and_updates_menu_with_price_and_stock_audit_logs(): void
    {
        $owner = User::factory()->owner()->create();
        $category = MenuCategory::factory()->create();

        $this->actingAs($owner)
            ->post(route('admin.menu.store'), [
                'name' => 'Kopi Uji Audit',
                'category_id' => $category->id,
                'price' => -5000,
                'stock_status' => 'available',
            ])
            ->assertSessionHasErrors('price');

        $this->actingAs($owner)
            ->post(route('admin.menu.store'), [
                'name' => 'Kopi Uji Audit',
                'category_id' => $category->id,
                'price' => 25000,
                'description' => 'Kopi untuk pengujian.',
                'stock_status' => 'available',
                'tags' => ['Signature'],
                'is_featured' => '1',
                'sort_order' => 3,
            ])
            ->assertRedirect(route('admin.menu.index'))
            ->assertSessionHas('success');

        $item = MenuItem::query()->where('name', 'Kopi Uji Audit')->firstOrFail();
        $this->assertSame('kopi-uji-audit', $item->slug);
        $this->assertSame(['Signature'], $item->tags);
        $this->assertTrue($item->is_featured);

        $createLog = AuditLog::query()
            ->where('target_type', 'MenuItem')
            ->where('target_id', $item->id)
            ->where('action', 'create')
            ->first();

        $this->assertNotNull($createLog);
        $this->assertSame($owner->id, $createLog->actor_id);
        $this->assertEquals(25000, (float) $createLog->after_data['price']);

        $this->actingAs($owner)
            ->put(route('admin.menu.update', $item), [
                'name' => 'Kopi Uji Audit',
                'category_id' => $category->id,
                'price' => 32000,
                'description' => 'Harga berubah.',
                'stock_status' => 'available',
                'tags' => ['Signature', 'Less Sugar'],
            ])
            ->assertRedirect(route('admin.menu.index'));

        $this->assertEquals(32000, (float) $item->fresh()->price);

        $priceLog = AuditLog::query()
            ->where('target_type', 'MenuItem')
            ->where('target_id', $item->id)
            ->where('action', 'update')
            ->latest('id')
            ->first();

        $this->assertNotNull($priceLog);
        $this->assertEquals(25000, (float) $priceLog->before_data['price']);
        $this->assertEquals(32000, (float) $priceLog->after_data['price']);

        $this->actingAs($owner)
            ->patch(route('admin.menu.stock', $item), ['stock_status' => 'sold_out'])
            ->assertSessionHasNoErrors();

        $stockLog = AuditLog::query()
            ->where('target_type', 'MenuItem')
            ->where('target_id', $item->id)
            ->where('action', 'status_change')
            ->latest('id')
            ->first();

        $this->assertNotNull($stockLog);
        $this->assertSame('available', $stockLog->before_data['stock_status']);
        $this->assertSame('sold_out', $stockLog->after_data['stock_status']);
    }

    public function test_menu_soft_delete_restore_and_hard_delete_are_audited(): void
    {
        $owner = User::factory()->owner()->create();
        $item = MenuItem::factory()->create(['name' => 'Menu Musiman']);

        $this->actingAs($owner)
            ->delete(route('admin.menu.destroy', $item))
            ->assertRedirect(route('admin.menu.index'))
            ->assertSessionHas('success');

        $this->assertSoftDeleted($item);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'soft_delete',
            'target_type' => 'MenuItem',
            'target_id' => $item->id,
        ]);

        $this->actingAs($owner)
            ->patch(route('admin.menu.restore', $item))
            ->assertRedirect(route('admin.menu.index', ['tab' => 'archive']));

        $this->assertNotSoftDeleted($item);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'restore',
            'target_type' => 'MenuItem',
            'target_id' => $item->id,
        ]);

        $this->actingAs($owner)
            ->delete(route('admin.menu.force-delete', $item))
            ->assertRedirect(route('admin.menu.index', ['tab' => 'archive']));

        $this->assertDatabaseMissing('menu_items', ['id' => $item->id]);

        $hardDeleteLog = AuditLog::query()
            ->where('target_type', 'MenuItem')
            ->where('target_id', $item->id)
            ->where('action', 'hard_delete')
            ->first();

        $this->assertNotNull($hardDeleteLog);
        $this->assertSame('Menu Musiman', $hardDeleteLog->before_data['name']);
    }

    public function test_category_with_menu_cannot_be_deleted_but_empty_category_can(): void
    {
        $owner = User::factory()->owner()->create();
        $occupied = MenuCategory::factory()->create(['name' => 'Kategori Terisi']);
        MenuItem::factory()->for($occupied, 'category')->create();

        $this->actingAs($owner)
            ->delete(route('admin.categories.destroy', $occupied))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('menu_categories', ['id' => $occupied->id]);

        $empty = MenuCategory::factory()->create(['name' => 'Kategori Kosong']);

        $this->actingAs($owner)
            ->delete(route('admin.categories.destroy', $empty))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('menu_categories', ['id' => $empty->id]);
    }

    public function test_promotion_validation_prevents_end_before_start_and_store_normalizes_time(): void
    {
        $owner = User::factory()->owner()->create();

        $payload = [
            'title' => 'Promo Uji',
            'content' => 'Isi promo uji.',
            'status' => 'published',
            'starts_at' => '2027-01-10T10:00',
            'ends_at' => '2027-01-10T09:00',
            'is_featured' => false,
        ];

        $this->actingAs($owner)
            ->post(route('admin.promotions.store'), $payload)
            ->assertSessionHasErrors('ends_at');

        $payload['starts_at'] = '2027-01-01T08:00';
        $payload['ends_at'] = '2027-01-15T20:00';

        $this->actingAs($owner)
            ->post(route('admin.promotions.store'), $payload)
            ->assertRedirect(route('admin.promotions.index'))
            ->assertSessionHas('success');

        $promotion = Promotion::query()->where('title', 'Promo Uji')->firstOrFail();
        $this->assertSame(PromotionStatus::Published, $promotion->status);
        $this->assertSame('promo-uji', $promotion->slug);
        $this->assertSame('2027-01-01 08:00', $promotion->starts_at->timezone('Asia/Jakarta')->format('Y-m-d H:i'));
        $this->assertSame('2027-01-15 20:00', $promotion->ends_at->timezone('Asia/Jakarta')->format('Y-m-d H:i'));

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'create',
            'target_type' => 'Promotion',
            'target_id' => $promotion->id,
        ]);
    }

    public function test_expired_published_promotion_hidden_publicly_but_available_via_signed_preview(): void
    {
        $owner = User::factory()->owner()->create();
        $expired = Promotion::factory()->expired()->create(['title' => 'Promo Lampau Signed']);
        $live = Promotion::factory()->live()->create(['title' => 'Promo Hidup Signed']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Promo Hidup Signed')
            ->assertDontSee('Promo Lampau Signed');

        $previewUrl = URL::temporarySignedRoute('promos.preview', now()->addMinutes(30), ['promotion' => $expired]);

        $this->get($previewUrl)
            ->assertOk()
            ->assertSee('Promo Lampau Signed')
            ->assertSee('PRATINJAU TERBATAS (SIGNED URL)')
            ->assertSee('Promo ini sedang tidak tayang di halaman publik.');

        $this->actingAs($owner)
            ->get(route('promos.preview', $expired))
            ->assertForbidden();

        $tampered = $previewUrl.'&extra=1';
        $this->get($tampered)->assertForbidden();

        $this->get(route('promos.preview', ['promotion' => $live, 'signature' => 'invalid', 'expires' => now()->addHour()->timestamp]))
            ->assertForbidden();
    }

    public function test_media_upload_requires_valid_image_and_stores_uuid_filename(): void
    {
        Storage::fake('public');

        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)
            ->post(route('admin.media.store'), [
                'file' => UploadedFile::fake()->createWithContent('dokumen.txt', 'bukan gambar'),
            ])
            ->assertSessionHasErrors('file');

        $this->actingAs($owner)
            ->post(route('admin.media.store'), [
                'file' => UploadedFile::fake()->create('terlalu-besar.png', 3000, 'image/png'),
            ])
            ->assertSessionHasErrors('file');

        $this->assertDatabaseCount('media_assets', 0);

        $this->actingAs($owner)
            ->post(route('admin.media.store'), [
                'file' => $this->fakePng('Kopi Pagi.png'),
                'alt_text' => 'Secangkir kopi pagi',
            ])
            ->assertRedirect(route('admin.media.index'))
            ->assertSessionHas('success');

        $asset = MediaAsset::query()->firstOrFail();

        $this->assertMatchesRegularExpression(
            '/^media\/[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}\.png$/',
            $asset->path,
        );
        $this->assertSame('Secangkir kopi pagi', $asset->alt_text);
        $this->assertSame('public', $asset->disk);
        $this->assertSame($owner->id, $asset->uploaded_by);
        $this->assertStringContainsString('image/png', $asset->mime_type);
        Storage::disk('public')->assertExists($asset->path);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'create',
            'target_type' => 'MediaAsset',
            'target_id' => $asset->id,
        ]);

        $this->actingAs($owner)
            ->put(route('admin.media.update', $asset), ['alt_text' => 'Alt text baru'])
            ->assertRedirect(route('admin.media.index'));

        $this->assertSame('Alt text baru', $asset->fresh()->alt_text);

        $this->actingAs($owner)
            ->delete(route('admin.media.destroy', $asset))
            ->assertRedirect(route('admin.media.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('media_assets', ['id' => $asset->id]);
        Storage::disk('public')->assertMissing($asset->path);
    }

    public function test_media_in_use_cannot_be_deleted(): void
    {
        Storage::fake('public');
        $owner = User::factory()->owner()->create();
        $asset = MediaAsset::factory()->create(['uploaded_by' => $owner->id]);
        Gallery::factory()->create(['media_id' => $asset->id]);

        $this->actingAs($owner)
            ->delete(route('admin.media.destroy', $asset))
            ->assertRedirect(route('admin.media.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('media_assets', ['id' => $asset->id]);
    }

    public function test_cms_settings_update_flushes_public_cache_and_updates_landing(): void
    {
        $owner = User::factory()->owner()->create();

        $this->get('/')->assertOk();
        $this->assertTrue(Cache::has(PublicContentService::CACHE_KEY));

        $this->actingAs($owner)
            ->put(route('admin.settings.update'), [
                'section' => 'seo',
                'seo' => [
                    'title' => 'Judul SEO Dari CMS',
                    'description' => 'Deskripsi baru dari CMS.',
                    'og_image' => null,
                ],
            ])
            ->assertRedirect(route('admin.settings.edit').'#section-seo')
            ->assertSessionHas('success');

        $this->assertFalse(Cache::has(PublicContentService::CACHE_KEY));
        $this->assertSame('Judul SEO Dari CMS', SiteSetting::get('seo')['title']);

        $this->get('/')
            ->assertOk()
            ->assertSee('<title>Judul SEO Dari CMS</title>', false)
            ->assertSee('Deskripsi baru dari CMS.');

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'create',
            'target_type' => 'SiteSetting',
        ]);

        $this->actingAs($owner)
            ->put(route('admin.settings.update'), [
                'section' => 'tidak-dikenal',
            ])
            ->assertSessionHasErrors('section');
    }

    public function test_gallery_and_testimonial_cms_updates_change_landing_content(): void
    {
        $owner = User::factory()->owner()->create();
        $media = MediaAsset::factory()->create();

        $this->actingAs($owner)
            ->post(route('admin.galleries.store'), [
                'media_id' => $media->id,
                'caption' => 'Sudut Baru Galeri',
                'sort_order' => 5,
                'is_visible' => '1',
            ])
            ->assertRedirect(route('admin.galleries.index'));

        $gallery = Gallery::query()->where('caption', 'Sudut Baru Galeri')->firstOrFail();

        $this->actingAs($owner)
            ->post(route('admin.testimonials.store'), [
                'author_name' => 'Tamu Uji',
                'author_role' => 'Penulis',
                'rating' => 5,
                'quote' => 'Tempat paling nyaman untuk menulis.',
                'sort_order' => 1,
                'is_visible' => '1',
            ])
            ->assertRedirect(route('admin.testimonials.index'));

        $testimonial = Testimonial::query()->where('author_name', 'Tamu Uji')->firstOrFail();

        $this->get('/')
            ->assertOk()
            ->assertSee('Sudut Baru Galeri')
            ->assertSee('Tamu Uji')
            ->assertSee('Tempat paling nyaman untuk menulis.');

        $this->actingAs($owner)
            ->put(route('admin.galleries.update', $gallery), [
                'media_id' => $media->id,
                'caption' => 'Sudut Galeri Diperbarui',
                'sort_order' => 5,
                'is_visible' => '0',
            ])
            ->assertRedirect(route('admin.galleries.index'));

        $this->actingAs($owner)
            ->put(route('admin.testimonials.update', $testimonial), [
                'author_name' => 'Tamu Uji',
                'author_role' => 'Penulis',
                'rating' => 4,
                'quote' => 'Kutipan yang diperbarui.',
                'sort_order' => 1,
                'is_visible' => '0',
            ])
            ->assertRedirect(route('admin.testimonials.index'));

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Sudut Galeri Diperbarui')
            ->assertDontSee('Kutipan yang diperbarui.');
    }

    public function test_owner_can_filter_audit_logs(): void
    {
        $owner = User::factory()->owner()->create();
        $item = MenuItem::factory()->create(['name' => 'Menu Log']);
        $item->update(['price' => 99000]);

        $this->actingAs($owner)
            ->get(route('admin.audit-logs.index', ['target' => 'MenuItem', 'action' => 'update']))
            ->assertOk()
            ->assertSee('Perbarui Data')
            ->assertSee('Menu #'.$item->id)
            ->assertSee('Lihat detail perubahan');
    }
}
