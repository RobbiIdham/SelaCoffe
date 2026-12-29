<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservationRequest;
use App\Models\Reservation;
use App\Services\PublicContentService;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PublicReservationController extends Controller
{
    public function store(StoreReservationRequest $request, ReservationService $service): RedirectResponse
    {
        $reservation = $service->create([
            'guest_name' => (string) $request->validated('guest_name'),
            'whatsapp_number' => (string) $request->validated('whatsapp_number'),
            'party_size' => (int) $request->validated('party_size'),
            'reserved_at' => $request->reservedAt(),
            'area_preference' => (string) $request->validated('area_preference'),
            'notes' => $request->validated('notes'),
        ]);

        return redirect()
            ->route('reservations.confirmation', ['reference' => $reservation->reference_code])
            ->with('reservation_created', true);
    }

    public function confirmation(string $reference): View
    {
        $reservation = Reservation::query()->where('reference_code', $reference)->firstOrFail();

        $settings = app(PublicContentService::class)->settings();
        $whatsappNumber = (string) ($settings['contact']['whatsapp_number'] ?? '');

        return view('public.reservation-confirmation', [
            'reservation' => $reservation,
            'waLink' => wa_link($whatsappNumber, $reservation->whatsappSummary()),
            'settings' => $settings,
        ]);
    }
}
