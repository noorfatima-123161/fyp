<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // database/migrations/xxxx_create_patients_table.php
public function up(): void
{
    Schema::create('patients', function (Blueprint $table) {
        $table->id();
        // Link to the User table (for portal login)
        $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
        
        $table->string('cnic', 15)->unique(); // e.g., 38403-1234567-1
        $table->date('date_of_birth');
        $table->enum('gender', ['male', 'female', 'other']);
        $table->string('phone');
        $table->text('address');
        
        // Medical Details
        $table->string('blood_type')->nullable(); // A+, B-, etc
        $table->text('allergies')->nullable();
        $table->text('chronic_diseases')->nullable();
        
        // Emergency Contact
        $table->string('emergency_contact_name');
        $table->string('emergency_contact_phone');
        
        $table->softDeletes(); // For soft deletes (Retain records)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};