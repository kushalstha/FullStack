<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_load_paginated_student_data(): void
    {
        $user = User::factory()->create();

        Student::create([
            'name' => 'Second Student',
            'email' => 'second@example.com',
            'phone' => '987654321',
        ]);

        Student::create([
            'name' => 'First Student',
            'email' => 'first@example.com',
            'phone' => '123456789',
        ]);

        $this->actingAs($user)
            ->getJson('/students/data?search=&page=1')
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1)
            ->assertJsonCount(2, 'students')
            ->assertJsonPath('students.0.email', 'second@example.com')
            ->assertJsonPath('students.1.email', 'first@example.com');
    }
}
