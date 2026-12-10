<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table): void {
            $table->id();
            $table->string('booking_code', 40)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('cottage_id')->constrained()->cascadeOnDelete();
            $table->string('booking_type', 20);
            $table->date('check_in_date')->index();
            $table->date('check_out_date')->index();
            $table->unsignedInteger('guests_count');
            $table->decimal('total_amount', 10, 2);
            $table->string('payment_status', 20)->default('unpaid');
            $table->string('payment_reference')->nullable();
            $table->string('status', 20)->default('pending')->index();
            $table->text('special_requests')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancellation_reason')->nullable();
            $table->timestamps();

            $table->index(['cottage_id', 'check_in_date', 'check_out_date', 'status'], 'bookings_availability_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
