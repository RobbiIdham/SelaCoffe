<?php

namespace Tests\Feature;

use App\Models\Gallery;
use App\Models\MediaAsset;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\Promotion;
use App\Models\Reservation;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPagesSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_open_every_cms_page(): void
    {
        $owner = User::factory()->owner()->create();
        $staff = User::factory()->staff()->create();
        $media = MediaAsset::factory()->create(['uploaded_by' => $owner->id]);
        $category = MenuCategory::factory()->create();
        $item = MenuItem::factory()->for($category, 'category')->create(['media_id' => $media->id]);
        $promotion = Promotion::factory()->live()->create(['media_id' => $media->id]);
        $reservation = Reservation::factory()->create();
        $gallery = Gallery::factory()->create(['media_id' => $media->id]);
        $testimonial = Testimonial::factory()->create();

        $urls = [
            route('admin.dashboard'),
            route('admin.menu.index'),
            route('admin.menu.create'),
            route('admin.menu.edit', $item),
            route('admin.categories.index'),
            route('admin.categories.create'),
            route('admin.categories.edit', $category),
            route('admin.promotions.index'),
            route('admin.promotions.create'),
            route('admin.promotions.edit', $promotion),
            route('admin.reservations.index'),
            route('admin.reservations.show', $reservation),
            route('admin.media.index'),
            route('admin.media.edit', $media),
            route('admin.galleries.index'),
            route('admin.galleries.edit', $gallery),
            route('admin.testimonials.index'),
            route('admin.testimonials.edit', $testimonial),
            route('admin.users.index'),
            route('admin.users.edit', $staff),
            route('admin.settings.edit'),
            route('admin.audit-logs.index'),
        ];

        foreach ($urls as $url) {
            $this->actingAs($owner)
                ->get($url)
                ->assertOk();
        }

        $this->actingAs($owner)
            ->get(route('admin.menu.index', ['tab' => 'archive', 'search' => 'Menu', 'status' => 'available']))
            ->assertOk();

        $this->actingAs($owner)
            ->get(route('admin.promotions.index', ['state' => 'Tayang', 'status' => 'published', 'search' => 'Promo']))
            ->assertOk();

        $this->actingAs($owner)
            ->get(route('admin.reservations.index', ['status' => 'pending', 'search' => $reservation->reference_code]))
            ->assertOk();
    }
}
