<?php

namespace Tests\Feature;

use App\Enums\ReservationStatus;
use App\Models\AuditLog;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ReservationStateMachineTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_transition_pending_to_confirmed_is_audited_with_before_and_after(): void
    {
        $staff = User::factory()->staff()->create();
        $reservation = Reservation::factory()->create(['status' => ReservationStatus::Pending]);

        $this->actingAs($staff)
            ->patch(route('admin.reservations.status', $reservation), ['status' => 'confirmed'])
            ->assertRedirect(route('admin.reservations.show', $reservation))
            ->assertSessionHas('success');

        $reservation->refresh();
        $this->assertSame(ReservationStatus::Confirmed, $reservation->status);
        $this->assertSame($staff->id, $reservation->handled_by);

        $log = AuditLog::query()
            ->where('target_type', 'Reservation')
            ->where('target_id', $reservation->id)
            ->where('action', 'status_change')
            ->latest('id')
            ->first();

        $this->assertNotNull($log);
        $this->assertSame($staff->id, $log->actor_id);
        $this->assertSame('pending', $log->before_data['status']);
        $this->assertSame('confirmed', $log->after_data['status']);
    }

    public function test_state_machine_blocks_invalid_and_final_transitions(): void
    {
        $staff = User::factory()->staff()->create();
        $reservation = Reservation::factory()->create(['status' => ReservationStatus::Pending]);

        $this->actingAs($staff)
            ->patch(route('admin.reservations.status', $reservation), ['status' => 'completed'])
            ->assertSessionHasErrors('status');
        $this->assertSame(ReservationStatus::Pending, $reservation->fresh()->status);

        $this->actingAs($staff)
            ->patch(route('admin.reservations.status', $reservation), ['status' => 'confirmed'])
            ->assertSessionHasNoErrors();
        $this->assertSame(ReservationStatus::Confirmed, $reservation->fresh()->status);

        $this->actingAs($staff)
            ->patch(route('admin.reservations.status', $reservation), ['status' => 'completed'])
            ->assertSessionHasNoErrors();
        $this->assertSame(ReservationStatus::Completed, $reservation->fresh()->status);

        $this->actingAs($staff)
            ->patch(route('admin.reservations.status', $reservation), ['status' => 'cancelled'])
            ->assertSessionHasErrors('status');
        $this->actingAs($staff)
            ->patch(route('admin.reservations.status', $reservation), ['status' => 'pending'])
            ->assertSessionHasErrors('status');
        $this->assertSame(ReservationStatus::Completed, $reservation->fresh()->status);

        $cancelled = Reservation::factory()->cancelled()->create();
        $this->actingAs($staff)
            ->patch(route('admin.reservations.status', $cancelled), ['status' => 'confirmed'])
            ->assertSessionHasErrors('status');
        $this->assertSame(ReservationStatus::Cancelled, $cancelled->fresh()->status);
    }

    public function test_pending_can_be_cancelled_directly(): void
    {
        $staff = User::factory()->staff()->create();
        $reservation = Reservation::factory()->create(['status' => ReservationStatus::Pending]);

        $this->actingAs($staff)
            ->patch(route('admin.reservations.status', $reservation), ['status' => 'cancelled'])
            ->assertSessionHasNoErrors();

        $this->assertSame(ReservationStatus::Cancelled, $reservation->fresh()->status);
    }

    public function test_staff_can_store_internal_note_and_filter_inbox(): void
    {
        $staff = User::factory()->staff()->create();
        $reservation = Reservation::factory()->create([
            'guest_name' => 'Tamu Filter',
            'status' => ReservationStatus::Pending,
            'reserved_at' => Carbon::parse('2027-01-05 14:00:00', 'Asia/Jakarta'),
        ]);
        Reservation::factory()->create([
            'guest_name' => 'Tamu Lain',
            'status' => ReservationStatus::Completed,
            'reserved_at' => Carbon::parse('2027-01-10 14:00:00', 'Asia/Jakarta'),
        ]);

        $this->actingAs($staff)
            ->patch(route('admin.reservations.note', $reservation), ['internal_note' => 'Meja nomor 4 disiapkan.'])
            ->assertRedirect(route('admin.reservations.show', $reservation));

        $this->assertSame('Meja nomor 4 disiapkan.', $reservation->fresh()->internal_note);

        $log = AuditLog::query()
            ->where('target_type', 'Reservation')
            ->where('target_id', $reservation->id)
            ->where('action', 'update')
            ->latest('id')
            ->first();

        $this->assertNotNull($log);
        $this->assertSame('Meja nomor 4 disiapkan.', $log->after_data['internal_note']);

        $this->actingAs($staff)
            ->get(route('admin.reservations.index', [
                'status' => 'pending',
                'search' => 'Filter',
                'date' => '2027-01-05',
            ]))
            ->assertOk()
            ->assertSee('Tamu Filter')
            ->assertDontSee('Tamu Lain');

        $this->actingAs($staff)
            ->get(route('admin.reservations.show', $reservation))
            ->assertOk()
            ->assertSee('Tamu Filter')
            ->assertSee('https://wa.me/', false)
            ->assertSee('Konfirmasi Reservasi')
            ->assertSee('Batalkan Reservasi');
    }

    public function test_final_reservation_detail_shows_locked_state(): void
    {
        $staff = User::factory()->staff()->create();
        $reservation = Reservation::factory()->completed()->create();

        $this->actingAs($staff)
            ->get(route('admin.reservations.show', $reservation))
            ->assertOk()
            ->assertSee('tidak dapat diubah lagi')
            ->assertDontSee('Batalkan Reservasi');
    }
}
