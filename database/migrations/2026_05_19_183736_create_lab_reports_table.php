<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // database/migrations/xxxx_create_lab_reports_table.php
public function up(): void
{
    Schema::create('lab_reports', function (Blueprint $table) {
        $table->id();
        $table->foreignId('patient_id')->constrained()->onDelete('cascade');
        $table->foreignId('doctor_id')->constrained('users'); // Doctor who ordered it
        
        $table->string('test_name'); // e.g., 'Complete Blood Count', 'X-Ray Chest'
        $table->enum('status', ['pending', 'processing', 'completed', 'cancelled'])->default('pending');
        
        // Store results as JSON to handle different types of tests flexibly
        $table->json('result_data')->nullable();
        
        // Automated Analysis
        $table->boolean('is_abnormal')->default(false);
        $table->text('notes')->nullable(); // Tech comments
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lab_reports');
    }
};
