<?php

namespace App\Models;

use App\Enums\ReportSectionType;
use App\Traits\HasSortOrder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReportTemplateSection extends Model
{
    use HasFactory, HasSortOrder;

    protected $fillable = [
        'report_template_id', 'section_key', 'section_name',
        'section_type', 'sort_order', 'is_active', 'config_json',
    ];

    protected function casts(): array
    {
        return [
            'section_type' => ReportSectionType::class,
            'is_active' => 'boolean',
            'config_json' => 'array',
        ];
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(ReportTemplate::class, 'report_template_id');
    }

    public function fields(): HasMany
    {
        return $this->hasMany(ReportTemplateField::class)->orderBy('sort_order');
    }
}
