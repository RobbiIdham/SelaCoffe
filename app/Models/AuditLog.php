<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'actor_id',
        'action',
        'target_type',
        'target_id',
        'before_data',
        'after_data',
        'created_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'before_data' => 'array',
            'after_data' => 'array',
            'created_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function actionLabel(): string
    {
        return match ($this->action) {
            'create' => 'Tambah Data',
            'update' => 'Perbarui Data',
            'status_change' => 'Ubah Status',
            'soft_delete' => 'Arsipkan (Soft Delete)',
            'restore' => 'Pulihkan dari Arsip',
            'hard_delete' => 'Hapus Permanen',
            default => $this->action,
        };
    }

    public function actionBadgeClass(): string
    {
        return match ($this->action) {
            'create' => 'bg-success-container text-on-success-container',
            'update' => 'bg-light-surface-variant text-light-primary',
            'status_change' => 'bg-light-secondary-container text-light-on-secondary-container',
            'soft_delete' => 'bg-warning-container text-on-warning-container',
            'restore' => 'bg-success-container text-on-success-container',
            'hard_delete' => 'bg-light-error-container text-light-on-error-container',
            default => 'bg-light-surface-container text-light-on-surface-variant',
        };
    }

    public function targetLabel(): string
    {
        $labels = [
            'MenuItem' => 'Menu',
            'MenuCategory' => 'Kategori Menu',
            'Promotion' => 'Promo & Event',
            'Reservation' => 'Reservasi',
            'Gallery' => 'Galeri',
            'Testimonial' => 'Testimoni',
            'SiteSetting' => 'Site Settings',
            'MediaAsset' => 'Media',
            'User' => 'Akun Staf',
        ];

        $label = $labels[$this->target_type] ?? $this->target_type;

        return $this->target_id ? "{$label} #{$this->target_id}" : $label;
    }
}
