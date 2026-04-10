<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('published_versions', function (Blueprint $table) {
            $table->id();
            $table->string('module_name'); // curriculum, assessment_formula, report_template, etc.
            $table->unsignedBigInteger('reference_id');
            $table->string('reference_type');
            $table->timestamp('published_at');
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['module_name', 'reference_type', 'reference_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('published_versions');
    }
};
