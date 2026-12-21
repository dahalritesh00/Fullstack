<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('student creation form renders its fields', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('students.create'))
        ->assertOk()
        ->assertSee('name="name"', false)
        ->assertSee('name="email"', false)
        ->assertSee('name="phone"', false)
        ->assertSee('name="address"', false)
        ->assertSee('name="date_of_birth"', false);
});

test('authenticated users can register students', function () {
    $response = $this->actingAs(User::factory()->create())
        ->post(route('students.store'), [
            'name' => 'Taylor Student',
            'email' => 'taylor@example.com',
            'phone' => '555-0100',
            'address' => '123 Example Street',
            'date_of_birth' => '2000-01-15',
        ]);

    $response->assertRedirect(route('students.index'));
    $this->assertDatabaseHas('students', [
        'name' => 'Taylor Student',
        'email' => 'taylor@example.com',
        'phone' => '555-0100',
    ]);
});
