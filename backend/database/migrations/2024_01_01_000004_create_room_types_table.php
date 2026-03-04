<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('code')->nullable();
            $table->text('description')->nullable();
            $table->integer('max_occupancy')->default(2);
            $table->integer('base_price')->default(0); // in cents
            $table->json('amenities')->nullable(); // TV, WiFi, AC, etc.
            $table->json('images')->nullable(); // array of image paths
            $table->integer('size_sqm')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('property_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_types');
    }
};
