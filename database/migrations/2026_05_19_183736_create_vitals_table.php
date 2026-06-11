<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_create_vitals_table.php
    public function up(): void
    {
        Schema::create('vitals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
        
        // Optional: Link to specific visit (Appointment or Emergency Case)
        $table->string('visit_type')->nullable(); // 'appointment' or 'emergency'
        $table->unsignedBigInteger('visit_id')->nullable();

        // The Data
        $table->decimal('bp_systolic', 5, 2); // e.g., 120.00
        $table->decimal('bp_diastolic', 5, 2); // e.g., 80.00
        $table->integer('heart_rate'); // BPM
        $table->decimal('oxygen_saturation', 5, 2); // SpO2 %
        $table->decimal('temperature', 5, 2); // Celsius
        $table->decimal('blood_sugar', 5, 2); // mg/dL

        // The Analysis
        $table->integer('risk_score')->default(0); // Calculated by system
        $table->enum('status', ['stable', 'warning', 'critical'])->default('stable');

        $table->timestamps();
        
        // Index for fast history retrieval
        $table->index(['patient_id', 'created_at']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vitals');
    }
};
