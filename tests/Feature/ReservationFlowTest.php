<?php

namespace Tests\Feature;

use App\Models\Reservation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ReservationFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(Carbon::parse('2026-12-29 09:00:00', 'Asia/Jakarta'));
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'guest_name' => 'Nadia Kusuma',
            'whatsapp_number' => '0812-3456-7890',
            'party_size' => 4,
            'reservation_date' => '2026-12-30',
            'reservation_time' => '10:00',
            'area_preference' => 'Indoor AC',
            'notes' => 'Meja dekat jendela',
        ], $overrides);
    }

    public function test_valid_reservation_creates_reference_code_and_confirmation_page(): void
    {
        $response = $this->post(route('reservations.store'), $this->validPayload());

        $response->assertRedirect(route('reservations.confirmation', ['reference' => 'SL-20261230-001']));
        $response->assertSessionHas('reservation_created', true);

        $this->assertDatabaseHas('reservations', [
            'reference_code' => 'SL-20261230-001',
            'guest_name' => 'Nadia Kusuma',
            'whatsapp_number' => '6281234567890',
            'party_size' => 4,
            'area_preference' => 'Indoor AC',
            'status' => 'pending',
        ]);

        $this->get(route('reservations.confirmation', ['reference' => 'SL-20261230-001']))
            ->assertOk()
            ->assertSee('SL-20261230-001')
            ->assertSee('Nadia Kusuma')
            ->assertSee('https://wa.me/6281234567890', false);
    }

    public function test_reference_code_sequence_increments_per_day(): void
    {
        $this->post(route('reservations.store'), $this->validPayload())
            ->assertRedirect(route('reservations.confirmation', ['reference' => 'SL-20261230-001']));

        $this->post(route('reservations.store'), $this->validPayload(['guest_name' => 'Tamu Kedua']))
            ->assertRedirect(route('reservations.confirmation', ['reference' => 'SL-20261230-002']));

        $this->assertDatabaseCount('reservations', 2);
    }

    public function test_party_size_boundaries_one_and_twenty_are_accepted(): void
    {
        $this->post(route('reservations.store'), $this->validPayload([
            'party_size' => 1,
            'area_preference' => 'Work Corner',
        ]))->assertSessionHasNoErrors();

        $this->post(route('reservations.store'), $this->validPayload([
            'party_size' => 20,
            'reservation_date' => '2026-12-31',
            'area_preference' => 'Outdoor Patio',
        ]))->assertSessionHasNoErrors();

        $this->assertDatabaseCount('reservations', 2);
    }

    public function test_validation_rejects_past_schedule_oversized_party_invalid_phone_and_honeypot(): void
    {
        $this->post(route('reservations.store'), $this->validPayload([
            'reservation_date' => '2026-12-28',
        ]))->assertSessionHasErrors('reservation_time');

        $this->post(route('reservations.store'), $this->validPayload([
            'reservation_date' => '2026-12-29',
            'reservation_time' => '08:00',
        ]))->assertSessionHasErrors('reservation_time');

        $this->post(route('reservations.store'), $this->validPayload([
            'party_size' => 21,
        ]))->assertSessionHasErrors('party_size');

        $this->post(route('reservations.store'), $this->validPayload([
            'whatsapp_number' => '12345',
        ]))->assertSessionHasErrors('whatsapp_number');

        $this->assertDatabaseCount('reservations', 0);
    }

    public function test_honeypot_field_rejects_submission(): void
    {
        $this->post(route('reservations.store'), $this->validPayload([
            'website' => 'https://spam.example',
        ]))->assertSessionHasErrors('website');

        $this->assertDatabaseCount('reservations', 0);
    }

    public function test_reservation_submission_is_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('reservations.store'), $this->validPayload([
                'reservation_date' => '2026-12-28',
            ]))->assertSessionHasErrors('reservation_time');
        }

        $response = $this->post(route('reservations.store'), $this->validPayload());

        $response->assertRedirect(route('home').'#reservasi');
        $response->assertSessionHasErrors('reservation');
        $this->assertDatabaseCount('reservations', 0);
    }

    public function test_unknown_confirmation_reference_returns_not_found(): void
    {
        $this->get(route('reservations.confirmation', ['reference' => 'SL-20260101-999']))
            ->assertNotFound();
    }

    public function test_reservation_service_reference_code_format(): void
    {
        $reservation = Reservation::factory()->create([
            'reference_code' => 'SL-20261230-001',
        ]);

        $this->assertMatchesRegularExpression('/^SL-\d{8}-\d{3}$/', $reservation->reference_code);
    }
}
