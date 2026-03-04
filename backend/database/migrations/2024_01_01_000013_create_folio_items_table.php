<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('folio_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('folio_id')->constrained()->cascadeOnDelete();
            $table->string('type'); // room_charge, pos, extra, adjustment, discount
            $table->string('description');
            $table->date('transaction_date');
            $table->integer('quantity')->default(1);
            $table->integer('unit_price')->default(0); // in cents
            $table->integer('total_amount')->default(0); // in cents
            $table->unsignedBigInteger('pos_order_id')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            
            $table->index('folio_id');
            $table->index('transaction_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('folio_items');
    }
};
