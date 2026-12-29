<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReservationStatus;
use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Reservation::class);

        $filters = [
            'status' => (string) $request->query('status', ''),
            'date' => (string) $request->query('date', ''),
            'search' => trim((string) $request->query('search', '')),
        ];

        $query = Reservation::query()->with('handler')->orderByDesc('reserved_at')->orderByDesc('id');

        if ($filters['status'] !== '' && ReservationStatus::tryFrom($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if ($filters['date'] !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $filters['date'])) {
            $timezone = config('sela.timezone', 'Asia/Jakarta');
            $start = Carbon::createFromFormat('Y-m-d', $filters['date'], $timezone)->startOfDay();
            $end = $start->copy()->endOfDay();
            $query->whereBetween('reserved_at', [$start, $end]);
        }

        if ($filters['search'] !== '') {
            $term = '%'.mb_strtolower($filters['search']).'%';
            $query->where(function ($sub) use ($term): void {
                $sub->whereRaw('LOWER(guest_name) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(reference_code) LIKE ?', [$term])
                    ->orWhere('whatsapp_number', 'like', $term);
            });
        }

        $reservations = $query->paginate(12)->withQueryString();

        $statusCounts = Reservation::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalCount = (int) $statusCounts->sum();

        return view('admin.reservations.index', compact('reservations', 'filters', 'statusCounts', 'totalCount'));
    }

    public function show(Reservation $reservation): View
    {
        $this->authorize('view', $reservation);

        $reservation->load('handler');
        $nextStatuses = $reservation->status->allowedTransitions();

        $waMessage = "Halo {$reservation->guest_name}, kami dari Sela Coffee Space. Kami ingin mengonfirmasi reservasi Anda dengan kode {$reservation->reference_code}.";
        $waChatLink = wa_link($reservation->whatsapp_number, $waMessage);

        return view('admin.reservations.show', compact('reservation', 'nextStatuses', 'waChatLink'));
    }

    public function updateStatus(Request $request, Reservation $reservation): RedirectResponse
    {
        $this->authorize('updateStatus', $reservation);

        $validated = $request->validate([
            'status' => ['required', Rule::enum(ReservationStatus::class)],
        ], [
            'status.required' => 'Status baru wajib dipilih.',
            'status.enum' => 'Status reservasi tidak valid.',
        ]);

        $next = ReservationStatus::from($validated['status']);

        if (! $reservation->status->canTransitionTo($next)) {
            throw ValidationException::withMessages([
                'status' => "Transisi status dari \"{$reservation->status->label()}\" ke \"{$next->label()}\" tidak diizinkan.",
            ]);
        }

        DB::transaction(function () use ($reservation, $next, $request): void {
            $reservation->update([
                'status' => $next,
                'handled_by' => $request->user()->id,
            ]);
        });

        return redirect()
            ->route('admin.reservations.show', $reservation)
            ->with('success', "Status reservasi {$reservation->reference_code} diperbarui menjadi \"{$next->label()}\".");
    }

    public function updateInternalNote(Request $request, Reservation $reservation): RedirectResponse
    {
        $this->authorize('updateInternalNote', $reservation);

        $validated = $request->validate([
            'internal_note' => ['nullable', 'string', 'max:1000'],
        ], [
            'internal_note.max' => 'Catatan internal maksimal 1000 karakter.',
        ]);

        $reservation->update([
            'internal_note' => $validated['internal_note'] ?? null,
        ]);

        return redirect()
            ->route('admin.reservations.show', $reservation)
            ->with('success', 'Catatan internal reservasi berhasil disimpan.');
    }
}
