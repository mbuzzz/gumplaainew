<?php

namespace App\Services\Curriculum;

use App\Models\AssessmentComponent;
use App\Models\AssessmentFormula;
use App\Models\AssessmentFormulaComponent;
use App\Models\CurriculumRule;
use App\Models\CurriculumRuleGroup;
use App\Models\CurriculumVersion;
use App\Models\ReportTemplate;
use App\Models\ReportTemplateSection;
use App\Models\TeachingDeviceField;
use App\Models\TeachingDeviceSchema;
use Illuminate\Support\Facades\DB;

/**
 * Clones an existing CurriculumVersion with all related data (deep copy).
 * Cloned version starts as Draft with version_number +1.
 */
class CurriculumCloneService
{
    /**
     * Clone a curriculum version.
     * Deep-copies: components, formulas + pivot, rule groups + rules,
     *              teaching device schemas + fields, report templates + sections + fields.
     *
     * @return CurriculumVersion The new cloned version (Draft)
     */
    public function clone(CurriculumVersion $source, array $overrides = []): CurriculumVersion
    {
        return DB::transaction(function () use ($source, $overrides): CurriculumVersion {
            // 1. Clone the version record itself
            $newVersion = CurriculumVersion::create(array_merge([
                'name'           => "Salinan dari {$source->name}",
                'code'           => $source->code . '-clone',
                'version_number' => $source->version_number + 1,
                'status'         => 'draft',
                'description'    => $source->description,
                'effective_date' => null,
                'cloned_from_id' => $source->id,
                'created_by'     => auth()->id(),
                'updated_by'     => auth()->id(),
            ], $overrides));

            // 2. Clone Assessment Components (old_id → new_id map for formula pivot)
            $componentIdMap = $this->cloneComponents($source, $newVersion);

            // 3. Clone Assessment Formulas + their component weights
            $this->cloneFormulas($source, $newVersion, $componentIdMap);

            // 4. Clone Curriculum Rule Groups + Rules
            $this->cloneRuleGroups($source, $newVersion);

            // 5. Clone Teaching Device Schemas + Fields
            $this->cloneTeachingDeviceSchemas($source, $newVersion);

            // 6. Clone Report Templates + Sections + Fields
            $this->cloneReportTemplates($source, $newVersion);

            return $newVersion->fresh();
        });
    }

    // ── Private helpers ────────────────────────────────────────────

    private function cloneComponents(CurriculumVersion $source, CurriculumVersion $target): array
    {
        $map = [];
        foreach ($source->assessmentComponents as $component) {
            $new = AssessmentComponent::create([
                'curriculum_version_id' => $target->id,
                'name'        => $component->name,
                'code'        => $component->code,
                'weight'      => $component->weight,
                'sort_order'  => $component->sort_order,
                'is_active'   => $component->is_active,
                'type'        => $component->type,
                'description' => $component->description,
                'created_by'  => auth()->id(),
                'updated_by'  => auth()->id(),
            ]);
            $map[$component->id] = $new->id;
        }
        return $map;
    }

    private function cloneFormulas(CurriculumVersion $source, CurriculumVersion $target, array $componentIdMap): void
    {
        foreach ($source->assessmentFormulas as $formula) {
            $newFormula = AssessmentFormula::create([
                'curriculum_version_id' => $target->id,
                'name'          => $formula->name,
                'code'          => $formula->code,
                'formula_type'  => $formula->formula_type,
                'formula_json'  => $formula->formula_json,
                'description'   => $formula->description,
                'status'        => 'draft',
                'version_number' => 1,
                'created_by'    => auth()->id(),
                'updated_by'    => auth()->id(),
            ]);

            // Re-map pivot with new component IDs
            foreach ($formula->components as $component) {
                $newComponentId = $componentIdMap[$component->id] ?? null;
                if ($newComponentId) {
                    AssessmentFormulaComponent::create([
                        'assessment_formula_id'    => $newFormula->id,
                        'assessment_component_id'  => $newComponentId,
                        'weight_override'           => $component->pivot->weight_override,
                        'sort_order'               => $component->pivot->sort_order,
                    ]);
                }
            }
        }
    }

    private function cloneRuleGroups(CurriculumVersion $source, CurriculumVersion $target): void
    {
        foreach ($source->ruleGroups()->with('rules')->get() as $group) {
            $newGroup = CurriculumRuleGroup::create([
                'curriculum_version_id' => $target->id,
                'name'        => $group->name,
                'code'        => $group->code,
                'sort_order'  => $group->sort_order,
                'is_active'   => $group->is_active,
                'created_by'  => auth()->id(),
                'updated_by'  => auth()->id(),
            ]);

            foreach ($group->rules as $rule) {
                CurriculumRule::create([
                    'curriculum_rule_group_id' => $newGroup->id,
                    'rule_key'    => $rule->rule_key,
                    'rule_value'  => $rule->rule_value,
                    'rule_type'   => $rule->rule_type,
                    'sort_order'  => $rule->sort_order,
                    'is_active'   => $rule->is_active,
                    'description' => $rule->description,
                    'created_by'  => auth()->id(),
                    'updated_by'  => auth()->id(),
                ]);
            }
        }
    }

    private function cloneTeachingDeviceSchemas(CurriculumVersion $source, CurriculumVersion $target): void
    {
        foreach (TeachingDeviceSchema::where('curriculum_version_id', $source->id)->with('fields')->get() as $schema) {
            $newSchema = TeachingDeviceSchema::create([
                'curriculum_version_id' => $target->id,
                'name'           => $schema->name,
                'code'           => $schema->code,
                'description'    => $schema->description,
                'status'         => 'draft',
                'version_number' => 1,
                'created_by'     => auth()->id(),
                'updated_by'     => auth()->id(),
            ]);

            foreach ($schema->fields as $field) {
                TeachingDeviceField::create([
                    'teaching_device_schema_id' => $newSchema->id,
                    'label'       => $field->label,
                    'field_key'   => $field->field_key,
                    'field_type'  => $field->field_type,
                    'is_required' => $field->is_required,
                    'is_active'   => $field->is_active,
                    'sort_order'  => $field->sort_order,
                    'options'     => $field->options,
                    'description' => $field->description,
                ]);
            }
        }
    }

    private function cloneReportTemplates(CurriculumVersion $source, CurriculumVersion $target): void
    {
        foreach (ReportTemplate::where('curriculum_version_id', $source->id)
            ->with(['sections.fields'])->get() as $template) {

            $newTemplate = ReportTemplate::create([
                'curriculum_version_id' => $target->id,
                'name'           => $template->name,
                'code'           => $template->code,
                'description'    => $template->description,
                'status'         => 'draft',
                'version_number' => 1,
                'created_by'     => auth()->id(),
                'updated_by'     => auth()->id(),
            ]);

            foreach ($template->sections as $section) {
                $newSection = ReportTemplateSection::create([
                    'report_template_id' => $newTemplate->id,
                    'name'        => $section->name,
                    'section_type' => $section->section_type,
                    'sort_order'  => $section->sort_order,
                    'is_active'   => $section->is_active,
                    'config_json' => $section->config_json,
                ]);

                foreach ($section->fields as $field) {
                    $newSection->fields()->create([
                        'field_key'    => $field->field_key,
                        'label'        => $field->label,
                        'field_type'   => $field->field_type,
                        'is_visible'   => $field->is_visible,
                        'sort_order'   => $field->sort_order,
                        'config_json'  => $field->config_json,
                    ]);
                }
            }
        }
    }
}
