<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pos_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('category')->nullable(); // food, beverage, spa, other
            $table->text('description')->nullable();
            $table->integer('price')->default(0); // in cents
            $table->decimal('tax_rate', 5, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('property_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pos_items');
    }
};
