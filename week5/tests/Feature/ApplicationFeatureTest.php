<?php

use App\Models\Student;
use App\Models\User;

test('a guest is redirected from protected course routes', function () {
    $this->get(route('courses.index'))
        ->assertRedirect(route('login'));
});

test('an admin can log in with the seeded credentials', function () {
    $admin = User::factory()->create([
        'email' => 'admin@example.com',
        'password' => 'Admin@123',
        'role' => 'admin',
    ]);

    $this->post(route('login'), [
        'email' => 'admin@example.com',
        'password' => 'Admin@123',
    ])->assertRedirect('/courses');

    $this->assertAuthenticatedAs($admin);
});

test('a user can register and create an owned course', function () {
    $this->post(route('register'), [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'Password123',
        'password_confirmation' => 'Password123',
    ])->assertRedirect('/courses');

    $user = User::where('email', 'test@example.com')->firstOrFail();

    $this->actingAs($user)
        ->post(route('courses.store'), [
            'name' => 'Laravel',
            'duration' => '12 weeks',
            'fee' => 499.50,
            'difficulty' => 'Intermediate',
        ])
        ->assertRedirect(route('courses.index'))
        ->assertSessionHas('success', 'Course created.');

    $this->assertDatabaseHas('courses', [
        'name' => 'Laravel',
        'user_id' => $user->id,
        'fee' => 499.50,
    ]);
});

test('a user cannot manage another users course', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $course = $owner->courses()->create([
        'name' => 'Private course',
        'duration' => '4 weeks',
        'fee' => 100,
        'difficulty' => 'Beginner',
    ]);

    $this->actingAs($other)
        ->get(route('courses.show', $course))
        ->assertForbidden();
});

test('a user can manage students', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('students.store'), [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'phone' => '07700000000',
        ])
        ->assertRedirect(route('students.index'));

    $student = Student::where('email', 'jane@example.com')->firstOrFail();

    $this->actingAs($user)
        ->put(route('students.update', $student), [
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'phone' => '07711111111',
        ])
        ->assertRedirect(route('students.index'));

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'Jane Smith',
        'phone' => '07711111111',
    ]);
});
