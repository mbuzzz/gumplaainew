<?php

namespace App\Models;

use App\Enums\FieldType;
use App\Traits\HasSortOrder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportTemplateField extends Model
{
    use HasFactory, HasSortOrder;

    protected $fillable = [
        'report_template_section_id', 'field_key', 'field_label',
        'field_type', 'data_source', 'sort_order',
        'is_required', 'is_visible', 'config_json',
    ];

    protected function casts(): array
    {
        return [
            'field_type' => FieldType::class,
            'is_required' => 'boolean',
            'is_visible' => 'boolean',
            'config_json' => 'array',
        ];
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(ReportTemplateSection::class, 'report_template_section_id');
    }
}
