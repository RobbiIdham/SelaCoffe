<?php

namespace App\Enums;

enum ReservationStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu Konfirmasi',
            self::Confirmed => 'Dikonfirmasi',
            self::Completed => 'Selesai',
            self::Cancelled => 'Dibatalkan',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Pending => 'bg-warning-container text-on-warning-container',
            self::Confirmed => 'bg-success-container text-on-success-container',
            self::Completed => 'bg-light-surface-variant text-light-primary',
            self::Cancelled => 'bg-light-error-container text-light-on-error-container',
        };
    }

    public function dotClass(): string
    {
        return match ($this) {
            self::Pending => 'bg-warning',
            self::Confirmed => 'bg-success',
            self::Completed => 'bg-light-primary',
            self::Cancelled => 'bg-light-error',
        };
    }

    /**
     * State machine transisi yang diizinkan (PRD 4.1).
     *
     * @return array<int, self>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Pending => [self::Confirmed, self::Cancelled],
            self::Confirmed => [self::Completed, self::Cancelled],
            self::Completed, self::Cancelled => [],
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->allowedTransitions(), true);
    }

    public function isFinal(): bool
    {
        return $this->allowedTransitions() === [];
    }

    public function actionLabel(): string
    {
        return match ($this) {
            self::Pending => 'Kembalikan ke Pending',
            self::Confirmed => 'Konfirmasi Reservasi',
            self::Completed => 'Tandai Selesai',
            self::Cancelled => 'Batalkan Reservasi',
        };
    }
}
