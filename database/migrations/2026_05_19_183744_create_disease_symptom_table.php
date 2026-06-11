<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_create_disease_symptom_table.php
public function up(): void
{
    Schema::create('disease_symptom', function (Blueprint $table) {
        $table->id();
        $table->foreignId('disease_id')->constrained()->onDelete('cascade');
        $table->foreignId('symptom_id')->constrained()->onDelete('cascade');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disease_symptom');
    }
};
