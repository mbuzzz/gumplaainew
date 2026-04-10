<?php

namespace App\Models;

use App\Enums\PublishStatus;
use App\Traits\HasCreatedUpdatedBy;
use App\Traits\HasPublishState;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TeachingDeviceSchema extends Model
{
    use HasFactory, HasPublishState, HasCreatedUpdatedBy;

    protected $fillable = [
        'curriculum_version_id', 'name', 'code', 'description',
        'status', 'version_number',
        'published_at', 'published_by', 'created_by', 'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => PublishStatus::class,
            'published_at' => 'datetime',
        ];
    }

    public function curriculumVersion(): BelongsTo
    {
        return $this->belongsTo(CurriculumVersion::class);
    }

    public function fields(): HasMany
    {
        return $this->hasMany(TeachingDeviceField::class)->orderBy('sort_order');
    }
}
