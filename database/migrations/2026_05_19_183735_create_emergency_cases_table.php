<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_create_emergency_cases_table.php
public function up(): void
{
    Schema::create('emergency_cases', function (Blueprint $table) {
        $table->id();
        $table->foreignId('patient_id')->constrained()->onDelete('cascade');
        
        // Triage Data
        $table->enum('priority', ['P1', 'P2', 'P3']); // P1: Critical, P2: Urgent, P3: Stable
        $table->text('symptoms')->nullable();
        
        // Resource Allocation
        $table->foreignId('doctor_id')->nullable()->constrained('users'); // Assigned Doctor
        $table->foreignId('bed_id')->nullable()->constrained()->onDelete('set null'); // Assigned Bed
        
        // Workflow Status
        $table->enum('status', ['triage', 'admitted', 'discharged', 'deceased'])->default('triage');
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emergency_cases');
    }
};
