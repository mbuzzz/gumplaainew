<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scheduling_configs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curriculum_version_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->json('school_days_json')->nullable();
            $table->string('status')->default('draft');
            $table->unsignedInteger('version_number')->default(1);
            $table->timestamp('published_at')->nullable();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('scheduling_time_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scheduling_config_id')->constrained()->cascadeOnDelete();
            $table->string('day_name');
            $table->string('session_name');
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_break')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('scheduling_constraints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scheduling_config_id')->constrained()->cascadeOnDelete();
            $table->string('constraint_key');
            $table->string('constraint_name');
            $table->string('constraint_type');
            $table->json('constraint_value_json')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scheduling_constraints');
        Schema::dropIfExists('scheduling_time_slots');
        Schema::dropIfExists('scheduling_configs');
    }
};
