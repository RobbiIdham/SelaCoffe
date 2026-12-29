<?php

namespace App\Enums;

enum PromotionStatus: string
{
    case Draft = 'draft';
    case Published = 'published';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Published => 'Published',
            self::Archived => 'Arsip',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Draft => 'bg-light-surface-container-high text-light-on-surface-variant',
            self::Published => 'bg-success-container text-on-success-container',
            self::Archived => 'bg-light-surface-variant text-light-primary',
        };
    }
}
