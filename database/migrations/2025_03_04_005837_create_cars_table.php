<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('vin')->unique();
            $table->string('name')->nullable();
            $table->string('year')->nullable();
            $table->string('make')->nullable();
            $table->string('model')->nullable();
            $table->string('odometer')->nullable();
            $table->string('engine')->nullable();
            $table->string('location')->nullable();
            $table->string('title')->nullable();
            $table->string('damage')->nullable();
            $table->string('lot')->nullable();
            $table->text('about')->nullable();
            $table->string('vehicle_location')->nullable();
            $table->string('primary_damage')->nullable();
            $table->string('price')->nullable();
            $table->json('image_urls')->nullable();
            $table->string('link')->nullable();
            $table->string('link2')->nullable();
            $table->string('block_href')->nullable();
            $table->string('video_link')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('cars');
    }
};
