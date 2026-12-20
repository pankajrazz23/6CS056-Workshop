<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('returns only matching courses owned by the regular user', function () {
    $owner = User::factory()->create(['role' => 'user']);
    $otherUser = User::factory()->create(['role' => 'user']);

    $owner->courses()->create([
        'name' => 'Laravel Fundamentals',
        'description' => 'Course owned by the signed-in user',
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $otherUser->courses()->create([
        'name' => 'Laravel Administration',
        'description' => 'Private to another user',
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    $response = $this->actingAs($owner)
        ->getJson(route('courses.search', ['search' => 'Laravel']));

    $response->assertOk()
        ->assertJsonCount(1)
        ->assertJsonFragment(['name' => 'Laravel Fundamentals'])
        ->assertJsonMissing(['name' => 'Laravel Administration']);
});

it('allows administrators to search courses belonging to all users', function () {
    $owner = User::factory()->create(['role' => 'user']);
    $anotherOwner = User::factory()->create(['role' => 'user']);
    $admin = User::factory()->create(['role' => 'admin']);

    $owner->courses()->create([
        'name' => 'Laravel Fundamentals',
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $anotherOwner->courses()->create([
        'name' => 'Advanced Laravel',
        'difficulty' => 'Hard',
        'is_active' => true,
    ]);

    $this->actingAs($admin)
        ->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertOk()
        ->assertJsonCount(2);
});

it('returns an empty result when the course search has no matches', function () {
    $user = User::factory()->create(['role' => 'user']);
    $user->courses()->create([
        'name' => 'Laravel Fundamentals',
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->actingAs($user)
        ->getJson(route('courses.search', ['search' => 'nonexistent']))
        ->assertOk()
        ->assertExactJson([]);
});

it('requires authentication to search courses', function () {
    $this->getJson(route('courses.search'))
        ->assertUnauthorized();
});
