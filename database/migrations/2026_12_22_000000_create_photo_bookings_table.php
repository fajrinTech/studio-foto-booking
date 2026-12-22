<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photo_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->string('package_name');
            $table->dateTime('shoot_at')->index();
            $table->string('location');
            $table->string('status')->default('Menunggu');
            $table->string('result_url')->nullable();
            $table->string('result_file')->nullable();
            $table->timestamp('result_sent_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photo_bookings');
    }
};
