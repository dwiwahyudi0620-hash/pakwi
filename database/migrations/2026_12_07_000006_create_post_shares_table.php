<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('post_shares', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->string('platform'); // instagram | facebook | whatsapp | x
            $table->string('status')->default('belum'); // belum | siap | dibagikan
            $table->text('caption')->nullable();
            $table->string('shared_url')->nullable();
            $table->timestamp('shared_at')->nullable();
            $table->timestamps();
            $table->unique(['post_id', 'platform']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('post_shares');
    }
};
