<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title')->nullable();           // auto-generated from first message
            $table->string('provider')->default('openai'); // snapshot of provider used
            $table->string('model')->default('gpt-4o');    // snapshot of model used
            $table->json('messages');                      // [{role, content, created_at}]
            $table->integer('token_count')->default(0);    // total tokens used
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_conversations');
    }
};
