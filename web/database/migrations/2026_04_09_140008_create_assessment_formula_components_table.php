<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessment_formula_components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_formula_id')->constrained()->cascadeOnDelete();
            $table->foreignId('assessment_component_id')->constrained()->cascadeOnDelete();
            $table->decimal('weight_override', 5, 2)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['assessment_formula_id', 'assessment_component_id'], 'formula_component_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_formula_components');
    }
};
