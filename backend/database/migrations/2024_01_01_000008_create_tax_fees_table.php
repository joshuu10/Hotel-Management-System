<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tax_fees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->string('name'); // VAT, City Tax, Service Charge
            $table->string('type')->default('tax'); // tax, fee
            $table->decimal('rate', 5, 2)->default(0); // percentage
            $table->integer('fixed_amount')->nullable(); // in cents, if fixed
            $table->boolean('is_percentage')->default(true);
            $table->boolean('is_inclusive')->default(false); // included in price or added
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('property_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tax_fees');
    }
};
