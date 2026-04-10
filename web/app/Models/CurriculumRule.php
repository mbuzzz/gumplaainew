<?php

namespace App\Models;

use App\Enums\RuleType;
use App\Traits\HasSortOrder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CurriculumRule extends Model
{
    use HasFactory, HasSortOrder;

    protected $fillable = [
        'curriculum_rule_group_id',
        'rule_key',
        'rule_name',
        'rule_type',
        'rule_value_json',
        'description',
        'sort_order',
        'is_required',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'rule_type' => RuleType::class,
            'rule_value_json' => 'array',
            'is_required' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function ruleGroup(): BelongsTo
    {
        return $this->belongsTo(CurriculumRuleGroup::class, 'curriculum_rule_group_id');
    }
}
