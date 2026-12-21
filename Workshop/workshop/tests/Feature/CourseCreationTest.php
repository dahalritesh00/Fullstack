<?php

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('authenticated users can create courses', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('courses.store'), [
        'name' => 'Laravel Basics',
        'description' => 'An introduction to Laravel.',
        'duration' => 6,
        'fee' => 125.50,
        'difficulty' => 'Easy',
        'is_active' => 1,
    ]);

    $response->assertRedirect(route('courses.index'));
    $this->assertDatabaseHas('courses', [
        'name' => 'Laravel Basics',
        'user_id' => $user->id,
    ]);
});

test('course creation form renders its fields', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('courses.create'))
        ->assertOk()
        ->assertSee('name="name"', false)
        ->assertSee('name="_token"', false);
});
