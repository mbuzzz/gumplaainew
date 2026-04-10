<?php

namespace App\Services\Curriculum;

use App\Enums\PublishStatus;
use App\Models\CurriculumVersion;
use Illuminate\Support\Facades\DB;

/**
 * Handles the publish/archive workflow for curriculum versions.
 * Publishing a version archives the current active version atomically.
 *
 * Rules:
 *  - Only one CurriculumVersion can be "published" at a time.
 *  - The previously published version is auto-archived.
 *  - Draft versions can be published, archived versions can be republished.
 *  - Audit log is written via AuditLog::record() (same as observers).
 */
class CurriculumPublishService
{
    /**
     * Publish a curriculum version.
     * Archives any currently published version first.
     */
    public function publish(CurriculumVersion $version): void
    {
        if ($version->isPublished()) {
            throw new \LogicException("Kurikulum '{$version->name}' sudah berpublikasi.");
        }

        DB::transaction(function () use ($version) {
            // Archive the current published version
            CurriculumVersion::published()
                ->where('id', '!=', $version->id)
                ->each(fn ($v) => $v->markAsArchived());

            // Publish this version
            $version->markAsPublished(auth()->id());

            \App\Models\AuditLog::record(
                'curriculum_version', 'CurriculumVersion', $version->id,
                'published',
                ['status' => 'draft'],
                ['status' => 'published', 'published_by' => auth()->id()]
            );
        });
    }

    /**
     * Archive a curriculum version (manual archive without replacement).
     */
    public function archive(CurriculumVersion $version): void
    {
        if ($version->isArchived()) {
            throw new \LogicException("Kurikulum '{$version->name}' sudah diarsipkan.");
        }

        $version->markAsArchived();

        \App\Models\AuditLog::record(
            'curriculum_version', 'CurriculumVersion', $version->id,
            'archived',
            ['status' => $version->getOriginal('status')],
            ['status' => 'archived']
        );
    }

    /**
     * Revert a published version to draft (useful for corrections).
     * Note: this will leave no published version active.
     */
    public function revertToDraft(CurriculumVersion $version): void
    {
        if ($version->isDraft()) {
            throw new \LogicException("Kurikulum '{$version->name}' sudah berstatus draf.");
        }

        $version->markAsDraft();

        \App\Models\AuditLog::record(
            'curriculum_version', 'CurriculumVersion', $version->id,
            'reverted_to_draft',
            ['status' => 'published'],
            ['status' => 'draft']
        );
    }
}
