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
        Schema::create('lifetime_tires', function (Blueprint $table) {
            $table->id();
            $table->string('Unit');
            $table->string('Posisi');
            $table->integer('KM Install');
            $table->string('Serial Number');
            $table->string('Merk');
            $table->string('Size');
            $table->string('Pattern');
            $table->decimal('Plan Life Time', 10, 2)->default(0);
            $table->decimal('Actual Life Time', 10, 2)->default(0);
            $table->decimal('Total Cost', 12, 2)->default(0);
            $table->decimal('Plan Cost/Hours', 12, 2)->default(0);
            $table->decimal('Actual Cost/Hours', 12, 2)->default(0);
            $table->decimal('Original Tread', 10, 2)->default(0);
            $table->decimal('Original Tread Cost', 12, 2)->default(0);
            $table->decimal('Remaining Tread', 10, 2)->default(0);
            $table->decimal('Tread Used', 10, 2)->default(0);
            $table->decimal('Remaining Value', 12, 2)->default(0);
            $table->decimal('TUR %', 5, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lifetime_tires');
    }
};
