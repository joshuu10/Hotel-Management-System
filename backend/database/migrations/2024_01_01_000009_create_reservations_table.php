<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->string('confirmation_number')->unique();
            $table->enum('status', ['pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled', 'no_show'])->default('pending');
            $table->enum('source', ['walk_in', 'website', 'ota', 'corporate', 'phone', 'email'])->default('walk_in');
            $table->date('check_in_date');
            $table->date('check_out_date');
            $table->integer('adults')->default(1);
            $table->integer('children')->default(0);
            $table->integer('total_nights');
            $table->integer('total_amount')->default(0); // in cents
            $table->integer('paid_amount')->default(0); // in cents
            $table->integer('balance')->default(0); // in cents
            $table->foreignId('rate_plan_id')->nullable()->constrained()->nullOnDelete();
            $table->text('special_requests')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_group_booking')->default(false);
            $table->string('group_name')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            
            $table->index(['property_id', 'status']);
            $table->index(['property_id', 'check_in_date', 'check_out_date']);
            $table->index('confirmation_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
