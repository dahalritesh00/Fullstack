<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('regular users can search only their own matching courses', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $ownedCourse = $user->courses()->create([
        'name' => 'Laravel Basics',
        'duration' => 6,
        'fee' => 125.50,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $otherUser->courses()->create([
        'name' => 'Laravel Advanced',
        'duration' => 8,
        'fee' => 200,
        'difficulty' => 'Hard',
        'is_active' => true,
    ]);

    $response = $this->actingAs($user)
        ->getJson(route('courses.search', ['search' => 'laravel']));

    $response->assertOk()
        ->assertJsonCount(1)
        ->assertJsonFragment(['id' => $ownedCourse->id, 'name' => 'Laravel Basics'])
        ->assertJsonMissing(['name' => 'Laravel Advanced']);
});

test('regular users cannot view another user course', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $course = $owner->courses()->create([
        'name' => 'Private Laravel Course',
        'duration' => 6,
        'fee' => 125,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->actingAs($otherUser)
        ->get(route('courses.show', $course))
        ->assertForbidden();
});

test('admin course search includes matching courses from all users', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    $user = User::factory()->create();

    $admin->courses()->create([
        'name' => 'Laravel Administration',
        'duration' => 4,
        'fee' => 100,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    $user->courses()->create([
        'name' => 'Laravel for Beginners',
        'duration' => 5,
        'fee' => 75,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->actingAs($admin)
        ->getJson(route('courses.search', ['search' => 'laravel']))
        ->assertOk()
        ->assertJsonCount(2);
});

test('clearing course search returns all courses the user can access', function () {
    $user = User::factory()->create();

    foreach (['Laravel Basics', 'Web Design'] as $name) {
        $user->courses()->create([
            'name' => $name,
            'duration' => 6,
            'fee' => 125,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);
    }

    $this->actingAs($user)
        ->getJson(route('courses.search', ['search' => '']))
        ->assertOk()
        ->assertJsonCount(2);

    $this->getJson(route('courses.search', ['search' => 'no matching course']))
        ->assertOk()
        ->assertJsonCount(0);
});

test('course index renders the search input and existing course list', function () {
    $user = User::factory()->create();
    $user->courses()->create([
        'name' => 'Laravel Basics',
        'duration' => 6,
        'fee' => 125,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->actingAs($user)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee('id="course-search"', false)
        ->assertSee('Laravel Basics');
});
