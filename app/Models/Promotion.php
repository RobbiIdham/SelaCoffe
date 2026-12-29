<?php

namespace App\Models;

use App\Enums\PromotionStatus;
use App\Models\Concerns\Auditable;
use Database\Factories\PromotionFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Promotion extends Model
{
    /** @use HasFactory<PromotionFactory> */
    use Auditable, HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'media_id',
        'title',
        'slug',
        'content',
        'badge_text',
        'schedule_note',
        'price_label',
        'cta_label',
        'is_featured',
        'status',
        'starts_at',
        'ends_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => PromotionStatus::class,
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<MediaAsset, $this>
     */
    public function media(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class);
    }

    /**
     * Promo yang benar-benar tayang: published dan berada di dalam rentang waktu.
     *
     * @param  Builder<Promotion>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $now = Carbon::now();

        $query->where('status', PromotionStatus::Published->value)
            ->where('starts_at', '<=', $now)
            ->where('ends_at', '>=', $now);
    }

    public function isLive(): bool
    {
        $now = Carbon::now();

        return $this->status === PromotionStatus::Published
            && $this->starts_at->lessThanOrEqualTo($now)
            && $this->ends_at->greaterThanOrEqualTo($now);
    }

    public function stateLabel(): string
    {
        if ($this->status !== PromotionStatus::Published) {
            return $this->status->label();
        }

        $now = Carbon::now();

        if ($this->ends_at->lessThan($now)) {
            return 'Kedaluwarsa';
        }

        if ($this->starts_at->greaterThan($now)) {
            return 'Terjadwal';
        }

        return 'Tayang';
    }

    public function stateBadgeClass(): string
    {
        return match ($this->stateLabel()) {
            'Tayang' => 'bg-success-container text-on-success-container',
            'Terjadwal' => 'bg-light-secondary-container text-light-on-secondary-container',
            'Kedaluwarsa' => 'bg-light-error-container text-light-on-error-container',
            default => $this->status->badgeClass(),
        };
    }
}
