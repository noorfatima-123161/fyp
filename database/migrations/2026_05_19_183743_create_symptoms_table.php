<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_create_symptoms_table.php
public function up(): void
{
    Schema::create('symptoms', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // This was missing!
        $table->boolean('is_critical')->default(false); // This was missing!
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('symptoms');
    }
};
