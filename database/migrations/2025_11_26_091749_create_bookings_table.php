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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->string('booking_type'); // hotel, bus, flight, cab
            $table->unsignedBigInteger('item_id'); // hotel_room_id or schedule_id
            $table->date('check_in')->nullable();
            $table->date('check_out')->nullable();
            $table->json('passengers')->nullable();
            $table->decimal('total_amount',12,2);
            $table->string('status')->default('pending'); // pending, confirmed, cancelled
            $table->unsignedBigInteger('payment_id')->nullable();
            $table->timestamps();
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
