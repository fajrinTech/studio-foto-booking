<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 30)->unique();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('package_id')->constrained()->restrictOnDelete();
            $table->foreignId('photographer_id')->constrained()->restrictOnDelete();
            $table->date('shoot_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('location');
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('total_price');
            $table->unsignedBigInteger('dp_amount');
            $table->string('status', 30)->default('menunggu_pembayaran')->index();
            $table->string('result_link')->nullable();
            $table->string('result_file')->nullable();
            $table->timestamps();

            $table->index(['photographer_id', 'shoot_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
