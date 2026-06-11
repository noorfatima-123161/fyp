<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_create_medicines_table.php
public function up(): void
{
    Schema::create('medicines', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('generic_name')->nullable();
        $table->string('manufacturer')->nullable();
        
        // Inventory Data
        $table->integer('stock')->default(0); // Current quantity
        $table->integer('reorder_level')->default(10); // Alert threshold
        $table->decimal('price', 10, 2); // Selling price per unit
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};
