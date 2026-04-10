<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchedulingConstraint extends Model
{
    use HasFactory;

    protected $fillable = [
        'scheduling_config_id', 'constraint_key', 'constraint_name',
        'constraint_type', 'constraint_value_json',
        'description', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'constraint_value_json' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function config(): BelongsTo
    {
        return $this->belongsTo(SchedulingConfig::class, 'scheduling_config_id');
    }
}
