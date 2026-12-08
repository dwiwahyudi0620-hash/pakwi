<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_generations', function (Blueprint $table) {
            $table->id();
            $table->string('topic');
            $table->text('points')->nullable();
            $table->string('model')->nullable();
            $table->string('provider')->default('gemini');
            $table->string('status')->default('draft'); // draft | used | failed
            $table->foreignId('post_id')->nullable()->constrained()->nullOnDelete();
            $table->text('result_summary')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_generations');
    }
};
