<?php

namespace App\Enums;

enum ReservationArea: string
{
    case WorkCorner = 'Work Corner';
    case Indoor = 'Indoor AC';
    case Outdoor = 'Outdoor Patio';

    public function description(): string
    {
        return match ($this) {
            self::WorkCorner => 'Meja panjang dengan stopkontak, cocok untuk fokus & rapat daring.',
            self::Indoor => 'Ruang ber-AC tenang di area utama kafe.',
            self::Outdoor => 'Patio taman teduh untuk obrolan santai.',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::WorkCorner => 'laptop_mac',
            self::Indoor => 'chair',
            self::Outdoor => 'deck',
        };
    }
}
