<?php

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('registers a user with the user role and authenticates them', function () {
    $this->post('/register', [
        'name' => 'Staff Member',
        'email' => 'staff@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
        'role' => 'admin',
    ])->assertRedirect(route('courses.index'));

    $user = User::where('email', 'staff@example.com')->firstOrFail();

    expect($user->role)->toBe('user');
    expect(Hash::check('Password123!', $user->password))->toBeTrue();
    $this->assertAuthenticatedAs($user);
});

it('rejects invalid registration data', function () {
    User::factory()->create(['email' => 'duplicate@example.com']);

    $this->post('/register', [])
        ->assertSessionHasErrors(['name', 'email', 'password']);

    $this->post('/register', [
        'name' => 'Staff',
        'email' => 'duplicate@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'different-password',
    ])->assertSessionHasErrors(['email', 'password']);
});

it('logs in and out a user', function () {
    $user = User::factory()->create([
        'email' => 'login@example.com',
        'password' => 'Password123!',
    ]);

    $this->post('/login', [
        'email' => 'login@example.com',
        'password' => 'Password123!',
    ])->assertRedirect(route('courses.index'));
    $this->assertAuthenticatedAs($user);

    $this->post('/logout')
        ->assertRedirect(route('login'));
    $this->assertGuest();
});

it('rejects invalid login credentials', function () {
    $this->post('/login', [
        'email' => 'missing@example.com',
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('email');
});

it('protects course and student routes from guests', function () {
    $this->get('/courses')->assertRedirect(route('login'));
    $this->get('/students')->assertRedirect(route('login'));
});

it('isolates courses between regular users', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $course = Course::factory()->for($owner)->create();

    $this->actingAs($otherUser)
        ->get(route('courses.show', $course))
        ->assertForbidden();

    $this->actingAs($owner)
        ->get(route('courses.show', $course))
        ->assertOk();
});

it('allows an administrator to manage another users course', function () {
    $owner = User::factory()->create();
    $admin = User::factory()->create(['role' => 'admin']);
    $course = Course::factory()->for($owner)->create();

    $this->actingAs($admin)
        ->get(route('courses.show', $course))
        ->assertOk();
});

it('sets the authenticated user as the course owner', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('courses.store'), [
            'name' => 'Owned Course',
            'description' => 'Owner test',
            'duration' => '8 weeks',
            'fee' => '500.00',
            'difficulty' => 'Easy',
            'is_active' => '1',
        ])
        ->assertRedirect(route('courses.index'));

    $this->assertDatabaseHas('courses', [
        'name' => 'Owned Course',
        'user_id' => $user->id,
    ]);
});
