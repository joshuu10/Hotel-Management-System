<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('folios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained()->cascadeOnDelete();
            $table->string('folio_number')->unique();
            $table->integer('total_charges')->default(0); // in cents
            $table->integer('total_payments')->default(0); // in cents
            $table->integer('balance')->default(0); // in cents
            $table->enum('status', ['open', 'closed', 'settled'])->default('open');
            $table->timestamps();
            
            $table->index('reservation_id');
            $table->index('folio_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('folios');
    }
};
