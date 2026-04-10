<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('curriculum_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curriculum_rule_group_id')->constrained()->cascadeOnDelete();
            $table->string('rule_key');
            $table->string('rule_name');
            $table->string('rule_type'); // text, boolean, number, json, array, formula_ref, template_ref
            $table->json('rule_value_json')->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_required')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('curriculum_rules');
    }
};
