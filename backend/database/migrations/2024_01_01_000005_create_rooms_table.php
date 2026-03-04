<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->foreignId('room_type_id')->constrained()->cascadeOnDelete();
            $table->string('number')->unique();
            $table->string('floor')->nullable();
            $table->enum('status', ['available', 'occupied', 'out_of_order', 'maintenance'])->default('available');
            $table->enum('housekeeping_status', ['clean', 'dirty', 'inspected', 'out_of_order'])->default('clean');
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['property_id', 'status']);
            $table->index(['property_id', 'housekeeping_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
