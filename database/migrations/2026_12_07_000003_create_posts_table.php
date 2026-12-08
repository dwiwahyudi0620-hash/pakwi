<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->longText('body');
            $table->string('category')->nullable();
            $table->string('status')->default('draft'); // draft | published | scheduled
            $table->timestamp('published_at')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('author')->nullable();
            $table->boolean('ai_generated')->default(false);
            $table->string('ai_topic')->nullable();
            $table->string('ai_model')->nullable();
            $table->string('hashtags')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
