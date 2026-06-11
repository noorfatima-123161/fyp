<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_create_appointments_table.php
public function up(): void
{
    Schema::create('appointments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('patient_id')->constrained()->onDelete('cascade');
        $table->foreignId('doctor_id')->constrained('users')->onDelete('cascade');
        
        $table->date('appointment_date');
        $table->time('appointment_time');
        
        // Status management
        $table->enum('status', ['scheduled', 'confirmed', 'in_progress', 'completed', 'cancelled'])->default('scheduled');
        
        // Queue logic
        $table->integer('queue_number')->nullable(); 
        
        $table->text('reason')->nullable();
        $table->text('notes')->nullable();
        
        $table->timestamps();
        
        // Index for faster searching
        $table->index(['doctor_id', 'appointment_date', 'appointment_time']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
