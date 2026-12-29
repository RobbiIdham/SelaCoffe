<?php

namespace App\Services;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use Carbon\CarbonInterface;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ReservationService
{
    /**
     * Buat reservasi baru dengan kode referensi unik: SL-YYYYMMDD-NNN.
     *
     * @param  array{guest_name: string, whatsapp_number: string, party_size: int, reserved_at: CarbonInterface, area_preference: string, notes?: ?string}  $data
     */
    public function create(array $data): Reservation
    {
        $reservedAt = Carbon::instance($data['reserved_at'])->timezone(config('sela.timezone', 'Asia/Jakarta'));
        $dateKey = $reservedAt->format('Ymd');

        for ($attempt = 0; $attempt < 5; $attempt++) {
            try {
                return DB::transaction(function () use ($data, $reservedAt, $dateKey): Reservation {
                    $prefix = "SL-{$dateKey}-";

                    $last = Reservation::query()
                        ->where('reference_code', 'like', $prefix.'%')
                        ->orderByDesc('reference_code')
                        ->lockForUpdate()
                        ->value('reference_code');

                    $sequence = $last ? ((int) substr((string) $last, strlen($prefix))) + 1 : 1;

                    return Reservation::query()->create([
                        'reference_code' => $prefix.str_pad((string) $sequence, 3, '0', STR_PAD_LEFT),
                        'guest_name' => $data['guest_name'],
                        'whatsapp_number' => $data['whatsapp_number'],
                        'party_size' => $data['party_size'],
                        'reserved_at' => $reservedAt,
                        'area_preference' => $data['area_preference'],
                        'notes' => $data['notes'] ?? null,
                        'status' => ReservationStatus::Pending,
                    ]);
                });
            } catch (UniqueConstraintViolationException $exception) {
                if ($attempt === 4) {
                    throw $exception;
                }
            }
        }

        throw new RuntimeException('Gagal membuat kode referensi reservasi.');
    }
}
