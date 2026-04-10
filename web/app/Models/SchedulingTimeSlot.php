<?php

namespace App\Models;

use App\Traits\HasSortOrder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchedulingTimeSlot extends Model
{
    use HasFactory, HasSortOrder;

    protected $fillable = [
        'scheduling_config_id', 'day_name', 'session_name',
        'start_time', 'end_time', 'sort_order',
        'is_break', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_break' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function config(): BelongsTo
    {
        return $this->belongsTo(SchedulingConfig::class, 'scheduling_config_id');
    }
}
