<?php

namespace Database\Factories;

use App\Enums\ReservationArea;
use App\Enums\ReservationStatus;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Reservation>
 */
class ReservationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $reservedAt = Carbon::now()->addDays(fake()->numberBetween(1, 14))->setTime(fake()->numberBetween(9, 20), 0);

        return [
            'reference_code' => 'SL-'.$reservedAt->format('Ymd').'-'.fake()->unique()->numerify('###'),
            'guest_name' => fake()->name(),
            'whatsapp_number' => '628'.fake()->numerify('##########'),
            'party_size' => fake()->numberBetween(1, 8),
            'reserved_at' => $reservedAt,
            'area_preference' => fake()->randomElement(ReservationArea::cases()),
            'notes' => fake()->optional()->sentence(),
            'internal_note' => null,
            'status' => ReservationStatus::Pending,
            'handled_by' => null,
        ];
    }

    public function confirmed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ReservationStatus::Confirmed,
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ReservationStatus::Completed,
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ReservationStatus::Cancelled,
        ]);
    }

    public function past(): static
    {
        return $this->state(fn (array $attributes): array => [
            'reserved_at' => Carbon::now()->subDay(),
        ]);
    }
}
