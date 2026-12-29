<?php

namespace Database\Factories;

use App\Enums\StockStatus;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<MenuItem>
 */
class MenuItemFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = Str::title(fake()->unique()->words(3, true));

        return [
            'category_id' => MenuCategory::factory(),
            'media_id' => null,
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 999),
            'price' => fake()->numberBetween(15, 70) * 1000,
            'description' => fake()->sentence(10),
            'stock_status' => StockStatus::Available,
            'tags' => [],
            'is_featured' => false,
            'sort_order' => fake()->numberBetween(0, 30),
        ];
    }

    public function lowStock(): static
    {
        return $this->state(fn (array $attributes): array => [
            'stock_status' => StockStatus::LowStock,
        ]);
    }

    public function soldOut(): static
    {
        return $this->state(fn (array $attributes): array => [
            'stock_status' => StockStatus::SoldOut,
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_featured' => true,
        ]);
    }

    /**
     * @param  array<int, string>  $tags
     */
    public function withTags(array $tags): static
    {
        return $this->state(fn (array $attributes): array => [
            'tags' => $tags,
        ]);
    }
}
