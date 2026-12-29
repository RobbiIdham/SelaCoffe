<?php

namespace App\Models;

use App\Enums\ReservationArea;
use App\Enums\ReservationStatus;
use App\Models\Concerns\Auditable;
use Database\Factories\ReservationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    /** @use HasFactory<ReservationFactory> */
    use Auditable, HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'reference_code',
        'guest_name',
        'whatsapp_number',
        'party_size',
        'reserved_at',
        'area_preference',
        'notes',
        'internal_note',
        'status',
        'handled_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'party_size' => 'integer',
            'reserved_at' => 'datetime',
            'area_preference' => ReservationArea::class,
            'status' => ReservationStatus::class,
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function canTransitionTo(ReservationStatus $next): bool
    {
        return $this->status->canTransitionTo($next);
    }

    /**
     * Ringkasan reservasi untuk pesan WhatsApp.
     */
    public function whatsappSummary(): string
    {
        $when = $this->reserved_at->copy()->timezone(config('sela.timezone'));

        return sprintf(
            'Halo Sela Coffee Space, saya ingin konfirmasi reservasi (%s) a.n. %s untuk %d tamu pada %s pukul %s WIB di area %s.',
            $this->reference_code,
            $this->guest_name,
            $this->party_size,
            $when->translatedFormat('l, d F Y'),
            $when->format('H.i'),
            $this->area_preference->value,
        );
    }
}
