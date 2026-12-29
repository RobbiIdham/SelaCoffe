<?php

namespace App\Enums;

enum StockStatus: string
{
    case Available = 'available';
    case LowStock = 'low_stock';
    case SoldOut = 'sold_out';

    public function label(): string
    {
        return match ($this) {
            self::Available => 'Tersedia',
            self::LowStock => 'Stok Menipis',
            self::SoldOut => 'Habis Hari Ini',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Available => 'bg-success-container text-on-success-container',
            self::LowStock => 'bg-warning-container text-on-warning-container',
            self::SoldOut => 'bg-light-error-container text-light-on-error-container',
        };
    }

    public function dotClass(): string
    {
        return match ($this) {
            self::Available => 'bg-success',
            self::LowStock => 'bg-warning',
            self::SoldOut => 'bg-light-error',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Available => 'check_circle',
            self::LowStock => 'schedule',
            self::SoldOut => 'block',
        };
    }
}
