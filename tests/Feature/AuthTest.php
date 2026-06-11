<?php
// tests/Feature/AuthTest.php

namespace Tests\Feature;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AuthTest extends TestCase
{
    public function test_admin_can_access_admin_dashboard()
    {
        // Create user with Admin role
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
    }

    public function test_doctor_cannot_access_admin_dashboard()
    {
        // Create user with Doctor role
        $doctor = User::factory()->create();
        $doctor->assignRole('Doctor');

        $response = $this->actingAs($doctor)->get('/admin/dashboard');
        $response->assertStatus(403); // Forbidden
    }
}