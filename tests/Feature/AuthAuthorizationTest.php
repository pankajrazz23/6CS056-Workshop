<?php

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('users can register and receive the default user role', function () {
    $response = $this->post('/register', [
        'name' => 'New Staff',
        'email' => 'staff@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
        'role' => 'admin',
    ]);

    $response->assertRedirect(route('courses.index'));
    $this->assertAuthenticated();

    $user = User::where('email', 'staff@example.com')->firstOrFail();
    expect($user->role)->toBe('user');
    expect(Hash::check('Password123!', $user->password))->toBeTrue();
});

test('registration rejects mismatched passwords', function () {
    $response = $this->from('/register')->post('/register', [
        'name' => 'New Staff',
        'email' => 'staff@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Different123!',
    ]);

    $response->assertRedirect('/register');
    $response->assertSessionHasErrors('password');
});

test('registration rejects invalid, duplicate, or missing required values', function () {
    User::factory()->create(['email' => 'existing@example.com']);

    $this->from('/register')->post('/register', [
        'name' => 'New Staff',
        'email' => 'not-an-email',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ])->assertSessionHasErrors('email');

    $this->from('/register')->post('/register', [
        'name' => 'New Staff',
        'email' => 'existing@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ])->assertSessionHasErrors('email');

    $this->from('/register')->post('/register', [])
        ->assertSessionHasErrors(['name', 'email', 'password']);
});

test('users can login and logout', function () {
    $user = User::factory()->create([
        'password' => 'Password123!',
        'role' => 'user',
    ]);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'Password123!',
    ])->assertRedirect(route('courses.index'));

    $this->assertAuthenticatedAs($user);

    $this->post('/logout')->assertRedirect(route('login'));
    $this->assertGuest();
    $this->get(route('courses.index'))->assertRedirect(route('login'));
});

test('login regenerates the session id', function () {
    $user = User::factory()->create(['password' => 'Password123!']);

    $this->get(route('login'));
    $originalSessionId = $this->app['session.store']->getId();

    $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'Password123!',
    ])->assertRedirect(route('courses.index'));

    expect($this->app['session.store']->getId())->not->toBe($originalSessionId);
});

test('invalid login is rejected', function () {
    User::factory()->create([
        'email' => 'staff@example.com',
        'password' => 'Password123!',
    ]);

    $this->post('/login', [
        'email' => 'staff@example.com',
        'password' => 'WrongPassword!',
    ])->assertSessionHasErrors([
        'email' => 'The provided credentials are invalid.',
    ]);

    $this->assertGuest();

    $this->post('/login', [
        'email' => 'missing@example.com',
        'password' => 'WrongPassword!',
    ])->assertSessionHasErrors([
        'email' => 'The provided credentials are invalid.',
    ]);
});

test('course routes require authentication', function () {
    $this->get('/courses')->assertRedirect(route('login'));
    $this->get('/courses/create')->assertRedirect(route('login'));
    $this->get('/students')->assertRedirect(route('login'));
    $this->get('/students/create')->assertRedirect(route('login'));
});

test('course ownership is isolated and admin can access every course', function () {
    $owner = User::factory()->create(['role' => 'user']);
    $otherUser = User::factory()->create(['role' => 'user']);
    $admin = User::factory()->create(['role' => 'admin']);

    $course = $owner->courses()->create([
        'name' => 'Owner Course',
        'description' => 'Private course',
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->actingAs($otherUser)
        ->get(route('courses.show', $course))
        ->assertForbidden();

    $this->actingAs($otherUser)
        ->get(route('courses.edit', $course))
        ->assertForbidden();

    $this->actingAs($otherUser)
        ->put(route('courses.update', $course), [
            'name' => 'Changed by unauthorized user',
            'difficulty' => 'Easy',
            'is_active' => 1,
        ])
        ->assertForbidden();

    $this->actingAs($otherUser)
        ->delete(route('courses.destroy', $course))
        ->assertForbidden();

    $this->actingAs($owner)
        ->get(route('courses.show', $course))
        ->assertOk();

    $this->actingAs($owner)
        ->put(route('courses.update', $course), [
            'name' => 'Updated by Owner',
            'description' => 'Owner update',
            'difficulty' => 'Medium',
            'is_active' => 1,
        ])
        ->assertRedirect(route('courses.index'));

    expect($course->fresh()->name)->toBe('Updated by Owner');

    $this->actingAs($admin)
        ->get(route('courses.show', $course))
        ->assertOk();

    $this->actingAs($admin)
        ->put(route('courses.update', $course), [
            'name' => 'Updated by Admin',
            'description' => 'Admin update',
            'difficulty' => 'Medium',
            'is_active' => 1,
        ])
        ->assertRedirect(route('courses.index'));

    expect($course->fresh()->name)->toBe('Updated by Admin');

    $this->actingAs($owner)
        ->delete(route('courses.destroy', $course))
        ->assertRedirect(route('courses.index'));

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});

test('creating a course uses the authenticated owner', function () {
    $user = User::factory()->create(['role' => 'user']);
    $otherUser = User::factory()->create(['role' => 'user']);

    $this->actingAs($user)->post('/courses', [
        'name' => 'Laravel Basics',
        'description' => 'Learn Laravel',
        'duration' => '8 weeks',
        'fee' => 299,
        'difficulty' => 'Easy',
        'is_active' => 1,
        'user_id' => $otherUser->id,
    ])->assertRedirect(route('courses.index'));

    $course = Course::where('name', 'Laravel Basics')->firstOrFail();
    expect($course->user_id)->toBe($user->id);
});

test('students are shared between all registered users', function () {
    $creator = User::factory()->create(['role' => 'user']);
    $otherUser = User::factory()->create(['role' => 'user']);
    $admin = User::factory()->create(['role' => 'admin']);

    $student = Student::create([
        'name' => 'Shared Student',
        'email' => 'shared@example.com',
        'phone' => '123456789',
    ]);

    $this->actingAs($creator)
        ->get(route('students.show', $student))
        ->assertOk();

    $this->actingAs($otherUser)
        ->get(route('students.edit', $student))
        ->assertOk();

    $this->actingAs($otherUser)
        ->put(route('students.update', $student), [
            'name' => 'Updated Shared Student',
            'email' => 'shared@example.com',
            'phone' => '123456789',
        ])
        ->assertRedirect(route('students.show', $student));

    expect($student->fresh()->name)->toBe('Updated Shared Student');

    $this->actingAs($admin)
        ->delete(route('students.destroy', $student))
        ->assertRedirect(route('students.index'));

    $this->assertDatabaseMissing('students', ['id' => $student->id]);
});

test('a regular user can create a student shared across the institute', function () {
    $user = User::factory()->create(['role' => 'user']);

    $this->actingAs($user)->post(route('students.store'), [
        'name' => 'Institute Student',
        'email' => 'institute-student@example.com',
        'phone' => '1234567890',
    ])->assertRedirect(route('students.index'));

    $this->assertDatabaseHas('students', [
        'email' => 'institute-student@example.com',
        'name' => 'Institute Student',
    ]);

    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin)
        ->get(route('students.index'))
        ->assertOk()
        ->assertSee('Institute Student');

    $this->actingAs($admin)->post(route('students.store'), [
        'name' => 'Admin Created Student',
        'email' => 'admin-created@example.com',
        'phone' => '1234567890',
    ])->assertRedirect(route('students.index'));

    $adminStudent = Student::where('email', 'admin-created@example.com')->firstOrFail();

    $this->actingAs($admin)
        ->put(route('students.update', $adminStudent), [
            'name' => 'Admin Updated Student',
            'email' => 'admin-created@example.com',
            'phone' => '1234567890',
        ])
        ->assertRedirect(route('students.show', $adminStudent));

    expect($adminStudent->fresh()->name)->toBe('Admin Updated Student');
});

test('regular course lists are private while admin lists all courses', function () {
    $owner = User::factory()->create(['role' => 'user']);
    $otherUser = User::factory()->create(['role' => 'user']);
    $admin = User::factory()->create(['role' => 'admin']);

    $owner->courses()->create([
        'name' => 'Private Course',
        'description' => 'Owner only',
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $otherUser->courses()->create([
        'name' => 'Other Course',
        'description' => 'Other owner',
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    $this->actingAs($owner)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee('Private Course')
        ->assertDontSee('Other Course');

    $this->actingAs($admin)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee('Private Course')
        ->assertSee('Other Course');
});

test('course and student list numbers restart at one and stay sequential', function () {
    $user = User::factory()->create(['role' => 'user']);

    $firstCourse = $user->courses()->create([
        'name' => 'Deleted Course',
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $user->courses()->create([
        'name' => 'First Visible Course',
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $user->courses()->create([
        'name' => 'Second Visible Course',
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    $firstCourse->delete();

    $firstStudent = Student::create([
        'name' => 'Deleted Student',
        'email' => 'deleted@example.com',
        'phone' => '123456789',
    ]);

    Student::create([
        'name' => 'First Visible Student',
        'email' => 'first@example.com',
        'phone' => '123456789',
    ]);

    Student::create([
        'name' => 'Second Visible Student',
        'email' => 'second@example.com',
        'phone' => '123456789',
    ]);

    $firstStudent->delete();

    $this->actingAs($user)
        ->get(route('courses.index'))
        ->assertSeeInOrder(['<td>1</td>', '<td>2</td>'], false)
        ->assertSee('First Visible Course')
        ->assertSee('Second Visible Course');

    $this->get(route('students.index'))
        ->assertOk()
        ->assertSee('<tbody id="student-table-body"></tbody>', false)
        ->assertDontSee('First Visible Student')
        ->assertDontSee('Second Visible Student');

    $this->getJson(route('students.data'))
        ->assertOk()
        ->assertJsonCount(2, 'students')
        ->assertJsonPath('students.0.name', 'First Visible Student')
        ->assertJsonPath('students.1.name', 'Second Visible Student');
});

test('administrator can create and delete courses owned by any user', function () {
    $owner = User::factory()->create(['role' => 'user']);
    $admin = User::factory()->create(['role' => 'admin']);
    $course = $owner->courses()->create([
        'name' => 'Owner Course',
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->actingAs($admin)->post(route('courses.store'), [
        'name' => 'Admin Course',
        'difficulty' => 'Hard',
        'is_active' => 1,
    ])->assertRedirect(route('courses.index'));

    $adminCourse = Course::where('name', 'Admin Course')->firstOrFail();
    expect($adminCourse->user_id)->toBe($admin->id);

    $this->delete(route('courses.destroy', $course))
        ->assertRedirect(route('courses.index'));

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});
