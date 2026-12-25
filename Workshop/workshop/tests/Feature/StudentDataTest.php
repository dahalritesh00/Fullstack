<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('student index returns the view without passing a student collection', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('students.index'))
        ->assertOk()
        ->assertViewIs('student.list')
        ->assertViewMissing('students');
});

test('student data returns ten records per page and pagination details', function () {
    $user = User::factory()->create();

    for ($number = 1; $number <= 12; $number++) {
        Student::create([
            'name' => "Student {$number}",
            'email' => "student{$number}@example.com",
            'phone' => '555-0100',
        ]);
    }

    $firstPage = $this->actingAs($user)
        ->getJson(route('students.data', ['page' => 1]));

    $firstPage->assertOk()
        ->assertJsonCount(10, 'students')
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 2);

    $secondPage = $this->getJson(route('students.data', ['page' => 2]));

    $secondPage->assertOk()
        ->assertJsonCount(2, 'students')
        ->assertJsonPath('current_page', 2)
        ->assertJsonPath('last_page', 2)
        ->assertJsonPath('students.0.name', 'Student 11');
});

test('student data searches names and email addresses and handles no matches', function () {
    $user = User::factory()->create();

    Student::create([
        'name' => 'John Student',
        'email' => 'john@example.com',
        'phone' => '555-0100',
    ]);

    Student::create([
        'name' => 'Taylor Student',
        'email' => 'lookup@example.com',
        'phone' => '555-0101',
    ]);

    $this->actingAs($user)
        ->getJson(route('students.data', ['search' => 'john']))
        ->assertOk()
        ->assertJsonCount(1, 'students')
        ->assertJsonPath('students.0.name', 'John Student')
        ->assertJsonPath('last_page', 1);

    $this->getJson(route('students.data', ['search' => 'lookup']))
        ->assertOk()
        ->assertJsonCount(1, 'students')
        ->assertJsonPath('students.0.name', 'Taylor Student');

    $this->getJson(route('students.data', ['search' => 'not found']))
        ->assertOk()
        ->assertJsonCount(0, 'students')
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1);
});
