<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservation_rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('room_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('room_type_id')->constrained()->cascadeOnDelete();
            $table->integer('rate_per_night')->default(0); // in cents
            $table->integer('total_amount')->default(0); // in cents
            $table->timestamps();
            
            $table->index('reservation_id');
            $table->index('room_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservation_rooms');
    }
};
