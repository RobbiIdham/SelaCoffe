<?php

namespace App\Models\Concerns;

use App\Services\AuditLogger;
use BackedEnum;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(function (Model $model): void {
            if (! $model->shouldAudit()) {
                return;
            }

            app(AuditLogger::class)->log(
                'create',
                class_basename($model),
                $model->getKey(),
                null,
                $model->auditSnapshot(),
            );
        });

        static::updated(function (Model $model): void {
            if (! $model->shouldAudit()) {
                return;
            }

            $before = [];
            $after = [];

            foreach ($model->getChanges() as $key => $value) {
                if (in_array($key, $model->auditExcludedFields(), true)) {
                    continue;
                }

                $before[$key] = self::normalizeAuditValue($model->getOriginal($key));
                $after[$key] = self::normalizeAuditValue($value);
            }

            if ($before === []) {
                return;
            }

            $action = array_intersect(array_keys($after), $model->auditStatusFields()) !== []
                ? 'status_change'
                : 'update';

            app(AuditLogger::class)->log(
                $action,
                class_basename($model),
                $model->getKey(),
                $before,
                $after,
            );
        });

        static::deleted(function (Model $model): void {
            if (! $model->shouldAudit()) {
                return;
            }

            $usesSoftDeletes = in_array(SoftDeletes::class, class_uses_recursive($model), true);

            if ($usesSoftDeletes && ! $model->isForceDeleting()) {
                app(AuditLogger::class)->log(
                    'soft_delete',
                    class_basename($model),
                    $model->getKey(),
                    $model->auditSnapshot(),
                    null,
                );

                return;
            }

            app(AuditLogger::class)->log(
                'hard_delete',
                class_basename($model),
                $model->getKey(),
                $model->auditSnapshot(),
                null,
            );
        });

        static::registerModelEvent('restored', function (Model $model): void {
            if (! $model->shouldAudit()) {
                return;
            }

            app(AuditLogger::class)->log(
                'restore',
                class_basename($model),
                $model->getKey(),
                null,
                $model->auditSnapshot(),
            );
        });
    }

    public function shouldAudit(): bool
    {
        return true;
    }

    /**
     * Kolom yang selalu dianggap perubahan status.
     *
     * @return array<int, string>
     */
    public function auditStatusFields(): array
    {
        return ['stock_status', 'status', 'is_active', 'is_visible', 'role'];
    }

    /**
     * @return array<int, string>
     */
    public function auditExcludedFields(): array
    {
        return ['updated_at', 'created_at', 'remember_token', 'password'];
    }

    /**
     * Snapshot atribut model yang aman disimpan sebagai JSON.
     *
     * @return array<string, mixed>
     */
    public function auditSnapshot(): array
    {
        $attributes = $this->attributesToArray();

        foreach ($this->auditExcludedFields() as $field) {
            unset($attributes[$field]);
        }

        return self::normalizeAuditValue($attributes);
    }

    protected static function normalizeAuditValue(mixed $value): mixed
    {
        if ($value instanceof BackedEnum) {
            return $value->value;
        }

        if ($value instanceof DateTimeInterface) {
            return $value->format(DATE_ATOM);
        }

        if (is_array($value)) {
            $normalized = [];

            foreach ($value as $key => $item) {
                $normalized[$key] = self::normalizeAuditValue($item);
            }

            return $normalized;
        }

        return $value;
    }
}
