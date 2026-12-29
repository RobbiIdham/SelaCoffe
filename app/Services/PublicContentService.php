<?php

namespace App\Services;

use App\Enums\StockStatus;
use App\Models\Gallery;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\Promotion;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class PublicContentService
{
    public const CACHE_KEY = 'sela.public.content.v1';

    /**
     * Data landing page yang sudah di-cache (di-reset otomatis oleh observer CMS).
     *
     * @return array<string, mixed>
     */
    public function content(): array
    {
        return Cache::remember(self::CACHE_KEY, now()->addMinutes(60), fn (): array => $this->build());
    }

    /**
     * @return array<string, mixed>
     */
    public function settings(): array
    {
        return $this->content()['settings'];
    }

    public function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * @return array<string, mixed>
     */
    public function build(): array
    {
        $stored = SiteSetting::query()->get()->mapWithKeys(fn (SiteSetting $setting): array => [$setting->key => $setting->value])->all();

        $settings = [];

        foreach (config('sela.defaults') as $key => $default) {
            $settings[$key] = $stored[$key] ?? $default;
        }

        $categories = MenuCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->with([
                'menuItems' => fn ($query) => $query
                    ->orderBy('sort_order')
                    ->orderBy('name')
                    ->with('media'),
            ])
            ->get();

        $allTags = [];

        foreach ($categories as $category) {
            foreach ($category->menuItems as $item) {
                foreach ($item->tags ?? [] as $tag) {
                    $allTags[$tag] = true;
                }
            }
        }

        $activeMenus = $categories->flatMap(fn (MenuCategory $category) => $category->menuItems);
        $availableCount = $activeMenus->filter(fn (MenuItem $item) => $item->stock_status !== StockStatus::SoldOut)->count();

        $promotions = Promotion::query()
            ->published()
            ->with('media')
            ->orderByDesc('is_featured')
            ->orderBy('ends_at')
            ->get();

        $galleries = Gallery::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->with('media')
            ->get();

        $testimonials = Testimonial::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return [
            'settings' => $settings,
            'categories' => $categories->toArray(),
            'promotions' => $promotions->toArray(),
            'galleries' => $galleries->toArray(),
            'testimonials' => $testimonials->toArray(),
            'tags' => array_keys($allTags),
            'available_count' => $availableCount,
            'menu_count' => $activeMenus->count(),
            'cached_at' => Carbon::now()->toIso8601String(),
        ];
    }
}
