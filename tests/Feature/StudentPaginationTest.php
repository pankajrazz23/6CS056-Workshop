<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('returns the student page without loading student records into the view', function () {
    $user = User::factory()->create(['role' => 'user']);
    Student::create([
        'name' => 'Hidden Until Fetch',
        'email' => 'fetch@example.com',
        'phone' => '5550001111',
    ]);

    $response = $this->actingAs($user)->get(route('students.index'));

    $response->assertOk()
        ->assertViewIs('student.list')
        ->assertViewMissing('students')
        ->assertSee('student-table-body')
        ->assertDontSee('Hidden Until Fetch');
});

it('returns students in stable pages of ten records', function () {
    $user = User::factory()->create(['role' => 'user']);

    foreach (range(1, 12) as $number) {
        Student::create([
            'name' => "Student {$number}",
            'email' => "student{$number}@example.com",
            'phone' => '5550001111',
        ]);
    }

    $this->actingAs($user)
        ->getJson(route('students.data', ['page' => 1]))
        ->assertOk()
        ->assertJsonCount(10, 'students')
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 2)
        ->assertJsonPath('per_page', 10)
        ->assertJsonPath('students.0.name', 'Student 1');

    $this->getJson(route('students.data', ['page' => 2]))
        ->assertOk()
        ->assertJsonCount(2, 'students')
        ->assertJsonPath('current_page', 2)
        ->assertJsonPath('students.0.name', 'Student 11');
});

it('filters students by name, email, or phone before paginating', function () {
    $user = User::factory()->create(['role' => 'user']);

    Student::create([
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.com',
        'phone' => '5550001111',
    ]);

    Student::create([
        'name' => 'Grace Hopper',
        'email' => 'grace@example.com',
        'phone' => '5550002222',
    ]);

    $this->actingAs($user)
        ->getJson(route('students.data', ['search' => 'ada', 'page' => 1]))
        ->assertOk()
        ->assertJsonCount(1, 'students')
        ->assertJsonPath('students.0.name', 'Ada Lovelace');

    $this->getJson(route('students.data', ['search' => '5550002222', 'page' => 1]))
        ->assertOk()
        ->assertJsonCount(1, 'students')
        ->assertJsonPath('students.0.name', 'Grace Hopper');
});

it('returns a one-page empty result and clamps a page beyond the last page', function () {
    $user = User::factory()->create(['role' => 'user']);
    Student::create([
        'name' => 'Only Student',
        'email' => 'only@example.com',
        'phone' => '5550001111',
    ]);

    $this->actingAs($user)
        ->getJson(route('students.data', ['page' => 20]))
        ->assertOk()
        ->assertJsonCount(1, 'students')
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1);

    $this->getJson(route('students.data', ['search' => 'not found']))
        ->assertOk()
        ->assertJsonCount(0, 'students')
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1);
});

it('requires authentication and valid pagination parameters for student data', function () {
    $this->getJson(route('students.data'))
        ->assertUnauthorized();

    $this->actingAs(User::factory()->create(['role' => 'user']))
        ->getJson(route('students.data', ['page' => 'invalid']))
        ->assertUnprocessable()
        ->assertJsonValidationErrors('page');
});
