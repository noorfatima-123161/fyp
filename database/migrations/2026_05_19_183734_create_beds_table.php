<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // database/migrations/xxxx_create_beds_table.php
public function up(): void
{
    Schema::create('beds', function (Blueprint $table) {
        $table->id();
        $table->string('bed_number'); // e.g., ICU-01, ER-05
        $table->enum('ward_type', ['ICU', 'Emergency', 'General', 'Private']);
        $table->enum('status', ['available', 'occupied', 'maintenance'])->default('available');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beds');
    }
};
