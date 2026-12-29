<?php

namespace Database\Factories;

use App\Enums\PromotionStatus;
use App\Models\Promotion;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @extends Factory<Promotion>
 */
class PromotionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'media_id' => null,
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 999),
            'content' => fake()->paragraph(3),
            'badge_text' => null,
            'schedule_note' => 'Setiap Hari • 07.00–22.00 WIB',
            'price_label' => 'Rp '.number_format(fake()->numberBetween(30, 120) * 1000, 0, ',', '.'),
            'cta_label' => 'Reservasi Sekarang',
            'is_featured' => false,
            'status' => PromotionStatus::Draft,
            'starts_at' => Carbon::now()->subDay(),
            'ends_at' => Carbon::now()->addWeek(),
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => PromotionStatus::Published,
        ]);
    }

    public function live(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => PromotionStatus::Published,
            'starts_at' => Carbon::now()->subDay(),
            'ends_at' => Carbon::now()->addWeek(),
        ]);
    }

    public function scheduled(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => PromotionStatus::Published,
            'starts_at' => Carbon::now()->addDays(2),
            'ends_at' => Carbon::now()->addDays(10),
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => PromotionStatus::Published,
            'starts_at' => Carbon::now()->subMonth(),
            'ends_at' => Carbon::now()->subDay(),
        ]);
    }

    public function archived(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => PromotionStatus::Archived,
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_featured' => true,
        ]);
    }
}
