<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('kind')->default('portfolio'); // app | portfolio
            $table->string('category')->nullable();
            $table->text('description');
            $table->longText('body')->nullable();
            $table->string('url')->nullable();
            $table->string('repo_url')->nullable();
            $table->string('year')->nullable();
            $table->string('role')->nullable();
            $table->string('tech')->nullable();
            $table->string('impact')->nullable();
            $table->string('status')->default('online'); // online | beta | internal | development
            $table->string('platform')->nullable();
            $table->boolean('featured')->default(false);
            $table->boolean('is_public')->default(true);
            $table->integer('sort_order')->default(0);
            $table->string('icon')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
