<?php

namespace App\Models;

use App\Enums\FieldType;
use App\Traits\HasSortOrder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeachingDeviceField extends Model
{
    use HasFactory, HasSortOrder;

    protected $fillable = [
        'teaching_device_schema_id', 'field_key', 'field_label',
        'field_type', 'placeholder', 'default_value',
        'options_json', 'validation_json', 'sort_order',
        'is_required', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'field_type' => FieldType::class,
            'options_json' => 'array',
            'validation_json' => 'array',
            'is_required' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function schema(): BelongsTo
    {
        return $this->belongsTo(TeachingDeviceSchema::class, 'teaching_device_schema_id');
    }
}
