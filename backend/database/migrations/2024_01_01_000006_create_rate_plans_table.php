<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rate_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->string('name'); // BAR, Corporate, Weekend, Seasonal, etc.
            $table->string('code')->nullable();
            $table->text('description')->nullable();
            $table->enum('type', ['bar', 'corporate', 'promotional', 'seasonal', 'weekend', 'group'])->default('bar');
            $table->integer('base_rate')->default(0); // in cents, can be override per room type
            $table->decimal('discount_percentage', 5, 2)->nullable();
            $table->date('valid_from')->nullable();
            $table->date('valid_to')->nullable();
            $table->json('applicable_days')->nullable(); // [1,2,3,4,5] for weekdays
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('property_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rate_plans');
    }
};
