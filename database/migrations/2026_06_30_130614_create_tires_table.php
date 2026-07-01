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
        Schema::create('tires', function (Blueprint $table) {
            $table->id();
            $table->string('unit')->index();
            $table->string('position'); // FL, FR, RL, RR
            $table->string('serial_number')->unique();
            $table->string('brand');
            $table->string('size');
            $table->string('pattern');
            $table->enum('status', ['active', 'repair', 'scrap'])->default('active');
            $table->date('install_date');
            $table->decimal('actual_lifetime_hours', 10, 2)->default(0);
            $table->decimal('total_cost', 15, 2)->default(0);
            $table->enum('condition', ['good', 'fair', 'bad'])->default('good');
            $table->integer('usage_days')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tires');
    }
};
