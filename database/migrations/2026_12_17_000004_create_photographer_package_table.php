<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photographer_package', function (Blueprint $table) {
            $table->foreignId('photographer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->primary(['photographer_id', 'package_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photographer_package');
    }
};
