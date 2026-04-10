<?php

namespace App\Traits;

use App\Enums\PublishStatus;
use Illuminate\Database\Eloquent\Builder;

trait HasPublishState
{
    public function initializeHasPublishState(): void
    {
        $this->mergeFillable(['status', 'published_at', 'published_by']);

        $this->mergeCasts([
            'status' => PublishStatus::class,
            'published_at' => 'datetime',
        ]);
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', PublishStatus::Draft);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', PublishStatus::Published);
    }

    public function scopeArchived(Builder $query): Builder
    {
        return $query->where('status', PublishStatus::Archived);
    }

    public function isDraft(): bool
    {
        return $this->status === PublishStatus::Draft;
    }

    public function isPublished(): bool
    {
        return $this->status === PublishStatus::Published;
    }

    public function isArchived(): bool
    {
        return $this->status === PublishStatus::Archived;
    }

    public function markAsPublished(?int $userId = null): void
    {
        $this->update([
            'status' => PublishStatus::Published,
            'published_at' => now(),
            'published_by' => $userId ?? auth()->id(),
        ]);
    }

    public function markAsArchived(): void
    {
        $this->update([
            'status' => PublishStatus::Archived,
        ]);
    }

    public function markAsDraft(): void
    {
        $this->update([
            'status' => PublishStatus::Draft,
            'published_at' => null,
            'published_by' => null,
        ]);
    }
}
