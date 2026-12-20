<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jasa_orders', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('contact');
            $table->string('package_slug')->nullable();
            $table->string('package_name');
            $table->json('addons')->nullable();
            $table->text('message')->nullable();
            $table->string('status')->default('baru')->index();
            $table->text('admin_note')->nullable();
            $table->unsignedBigInteger('total_price')->default(0);
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jasa_orders');
    }
};
