<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('photo_bookings', function (Blueprint $table) {
            $table->string('customer_email')->nullable()->index()->after('customer_name');
            $table->string('photographer_name')->nullable()->after('package_name');
            $table->unsignedBigInteger('total_price')->default(0)->after('photographer_name');
            $table->string('payment_status')->default('Belum Bayar')->after('total_price');
            $table->text('payment_note')->nullable()->after('payment_status');
        });
    }

    public function down(): void
    {
        Schema::table('photo_bookings', function (Blueprint $table) {
            $table->dropColumn(['customer_email', 'photographer_name', 'total_price', 'payment_status', 'payment_note']);
        });
    }
};
