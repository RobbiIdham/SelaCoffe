<?php

namespace App\Observers;

use App\Services\PublicContentService;
use Illuminate\Database\Eloquent\Model;

class ContentCacheObserver
{
    public function __construct(private PublicContentService $content) {}

    public function saved(Model $model): void
    {
        $this->content->flush();
    }

    public function deleted(Model $model): void
    {
        $this->content->flush();
    }

    public function restored(Model $model): void
    {
        $this->content->flush();
    }
}
