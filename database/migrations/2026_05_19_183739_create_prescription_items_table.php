<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // database/migrations/xxxx_create_prescription_items_table.php
public function up(): void
{
    Schema::create('prescription_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('prescription_id')->constrained()->onDelete('cascade');
        $table->foreignId('medicine_id')->constrained()->onDelete('cascade');
        
        $table->string('dosage'); // e.g., "1 tablet daily"
        $table->integer('quantity'); // How many to give
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescription_items');
    }
};
