<?php

namespace Tests\Feature;

use App\Enums\StockStatus;
use App\Models\MediaAsset;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\Promotion;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_cms_routes(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.menu.index'))->assertRedirect(route('login'));
        $this->get(route('admin.settings.edit'))->assertRedirect(route('login'));
    }

    public function test_owner_can_login_and_logout(): void
    {
        $owner = User::factory()->owner()->create([
            'email' => 'owner@sela.test',
            'password' => 'password',
        ]);

        $this->get(route('login'))->assertOk()->assertSee('Masuk CMS');

        $this->post(route('login.store'), [
            'email' => 'owner@sela.test',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($owner);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard');

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login_even_with_correct_password(): void
    {
        User::factory()->inactive()->staff()->create([
            'email' => 'nonaktif@sela.test',
            'password' => 'password',
        ]);

        $this->post(route('login.store'), [
            'email' => 'nonaktif@sela.test',
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_deactivated_user_is_logged_out_on_next_request(): void
    {
        $staff = User::factory()->staff()->create();

        $this->actingAs($staff)->get(route('admin.dashboard'))->assertOk();

        $staff->update(['is_active' => false]);

        $this->actingAs($staff->fresh())
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        User::factory()->staff()->create([
            'email' => 'rate@sela.test',
            'password' => 'password',
        ]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login.store'), [
                'email' => 'rate@sela.test',
                'password' => 'salah-total',
            ])->assertSessionHasErrors('email');
        }

        $this->post(route('login.store'), [
            'email' => 'rate@sela.test',
            'password' => 'password',
        ])
            ->assertStatus(429)
            ->assertSee('Terlalu banyak percobaan masuk');

        $this->assertGuest();
    }

    public function test_staff_can_access_dashboard_menu_listing_and_reservations(): void
    {
        $staff = User::factory()->staff()->create();
        $category = MenuCategory::factory()->create();
        $item = MenuItem::factory()->for($category, 'category')->create(['name' => 'Kopi Staf']);
        $reservation = Reservation::factory()->create();

        $this->actingAs($staff)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard');

        $this->actingAs($staff)
            ->get(route('admin.menu.index'))
            ->assertOk()
            ->assertSee('Kopi Staf');

        $this->actingAs($staff)
            ->get(route('admin.reservations.index'))
            ->assertOk()
            ->assertSee($reservation->reference_code);

        $this->actingAs($staff)
            ->get(route('admin.reservations.show', $reservation))
            ->assertOk()
            ->assertSee($reservation->guest_name);
    }

    public function test_staff_can_toggle_stock_status(): void
    {
        $staff = User::factory()->staff()->create();
        $item = MenuItem::factory()->create(['stock_status' => StockStatus::Available]);

        $this->actingAs($staff)
            ->patch(route('admin.menu.stock', $item), ['stock_status' => 'sold_out'])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame(StockStatus::SoldOut, $item->fresh()->stock_status);

        $this->actingAs($staff)
            ->patchJson(route('admin.menu.stock', $item), ['stock_status' => 'low_stock'])
            ->assertOk()
            ->assertJsonPath('stock_status', 'low_stock');

        $this->assertSame(StockStatus::LowStock, $item->fresh()->stock_status);
    }

    public function test_staff_is_forbidden_from_owner_only_pages_and_actions(): void
    {
        $staff = User::factory()->staff()->create();
        $colleague = User::factory()->staff()->create();
        $category = MenuCategory::factory()->create();
        $item = MenuItem::factory()->for($category, 'category')->create();
        $promotion = Promotion::factory()->create();
        $reservation = Reservation::factory()->create();

        $ownerOnlyGets = [
            route('admin.settings.edit'),
            route('admin.users.index'),
            route('admin.users.edit', $colleague),
            route('admin.audit-logs.index'),
            route('admin.media.index'),
            route('admin.media.edit', MediaAsset::factory()->create()),
            route('admin.menu.create'),
            route('admin.menu.edit', $item),
            route('admin.categories.index'),
            route('admin.categories.create'),
            route('admin.categories.edit', $category),
            route('admin.promotions.index'),
            route('admin.promotions.create'),
            route('admin.promotions.edit', $promotion),
            route('admin.galleries.index'),
            route('admin.testimonials.index'),
        ];

        foreach ($ownerOnlyGets as $url) {
            $this->actingAs($staff)->get($url)->assertForbidden();
        }

        $this->actingAs($staff)
            ->put(route('admin.settings.update'), [
                'section' => 'seo',
                'seo' => ['title' => 'Peretas', 'description' => '', 'og_image' => null],
            ])
            ->assertForbidden();

        $this->actingAs($staff)
            ->post(route('admin.users.store'), [
                'name' => 'Akun Baru',
                'email' => 'baru@sela.test',
                'role' => 'owner',
                'password' => 'password123',
                'is_active' => true,
            ])
            ->assertForbidden();

        $this->actingAs($staff)
            ->delete(route('admin.users.destroy', $colleague))
            ->assertForbidden();

        $this->actingAs($staff)
            ->post(route('admin.menu.store'), [
                'name' => 'Menu Liar',
                'category_id' => $category->id,
                'price' => 10000,
                'stock_status' => 'available',
            ])
            ->assertForbidden();

        $this->actingAs($staff)
            ->put(route('admin.menu.update', $item), [
                'name' => 'Menu Diubah Staf',
                'category_id' => $category->id,
                'price' => 10000,
                'stock_status' => 'available',
            ])
            ->assertForbidden();

        $this->actingAs($staff)
            ->delete(route('admin.menu.destroy', $item))
            ->assertForbidden();

        $this->actingAs($staff)
            ->delete(route('admin.menu.force-delete', $item))
            ->assertForbidden();

        $this->actingAs($staff)
            ->delete(route('admin.categories.destroy', $category))
            ->assertForbidden();

        $this->actingAs($staff)
            ->delete(route('admin.promotions.destroy', $promotion))
            ->assertForbidden();

        $this->actingAs($staff)
            ->post(route('admin.media.store'), [])
            ->assertForbidden();

        $this->assertNotSoftDeleted($item);
        $this->assertDatabaseHas('menu_items', ['id' => $item->id, 'name' => $item->name]);
        $this->assertDatabaseHas('users', ['id' => $colleague->id]);
        $this->assertDatabaseHas('promotions', ['id' => $promotion->id]);
        $this->assertDatabaseHas('reservations', ['id' => $reservation->id]);
    }

    public function test_owner_can_manage_staff_accounts_with_password_hashing(): void
    {
        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)
            ->post(route('admin.users.store'), [
                'name' => 'Staf Baru',
                'email' => 'staf.baru@sela.test',
                'role' => 'staff',
                'password' => 'rahasia123',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $created = User::query()->where('email', 'staf.baru@sela.test')->firstOrFail();
        $this->assertTrue($created->is_active);
        $this->assertFalse($created->isOwner());
        $this->assertNotSame('rahasia123', $created->getRawOriginal('password'));
        $this->assertTrue(Hash::check('rahasia123', $created->password));

        $this->actingAs($owner)
            ->put(route('admin.users.update', $created), [
                'name' => 'Staf Baru Diperbarui',
                'email' => 'staf.baru@sela.test',
                'role' => 'staff',
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.users.index'));

        $created->refresh();
        $this->assertSame('Staf Baru Diperbarui', $created->name);
        $this->assertFalse($created->is_active);

        $this->actingAs($owner)
            ->put(route('admin.users.update', $owner), [
                'name' => $owner->name,
                'email' => $owner->email,
                'role' => 'staff',
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('role');

        $this->assertTrue($owner->fresh()->isOwner());

        $this->actingAs($owner)
            ->delete(route('admin.users.destroy', $owner))
            ->assertForbidden();

        $this->actingAs($owner)
            ->delete(route('admin.users.destroy', $created))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $created->id]);
    }
}
