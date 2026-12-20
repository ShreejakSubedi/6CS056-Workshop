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
        'email' => 'not-an-email',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ])->assertSessionHasErrors('email');

    $this->post('/register', [
        'name' => 'Staff',
        'email' => 'duplicate@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'different-password',
    ])->assertSessionHasErrors(['email', 'password']);

    $this->assertDatabaseCount('users', 1);
});

it('logs in and out a user', function () {
    $user = User::factory()->create([
        'email' => 'login@example.com',
        'password' => 'Password123!',
    ]);
    $previousSessionId = session()->getId();

    $this->post('/login', [
        'email' => 'login@example.com',
        'password' => 'Password123!',
    ])->assertRedirect(route('courses.index'));
    $this->assertAuthenticatedAs($user);
    expect(session()->getId())->not->toBe($previousSessionId);

    $this->post('/logout')
        ->assertRedirect(route('login'));
    $this->assertGuest();
    $this->get('/courses')->assertRedirect(route('login'));
    $this->get('/students')->assertRedirect(route('login'));
});

it('rejects invalid login credentials', function () {
    User::factory()->create(['email' => 'known@example.com']);

    $this->post('/login', [
        'email' => 'missing@example.com',
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('email');

    $this->post('/login', [
        'email' => 'known@example.com',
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

    $this->actingAs($otherUser)
        ->get(route('courses.edit', $course))
        ->assertForbidden();

    $this->actingAs($otherUser)
        ->put(route('courses.update', $course), [
            'name' => 'Unauthorized update',
            'duration' => '1 week',
            'fee' => '0.00',
            'difficulty' => 'Easy',
        ])
        ->assertForbidden();

    $this->actingAs($otherUser)
        ->delete(route('courses.destroy', $course))
        ->assertForbidden();

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => $course->name,
        'user_id' => $owner->id,
    ]);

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

    $this->actingAs($admin)
        ->get(route('courses.edit', $course))
        ->assertOk();

    $this->actingAs($admin)
        ->put(route('courses.update', $course), [
            'name' => 'Admin updated course',
            'duration' => '12 weeks',
            'fee' => '100.00',
            'difficulty' => 'Medium',
        ])
        ->assertRedirect(route('courses.show', $course));

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'Admin updated course',
        'user_id' => $owner->id,
    ]);

    $this->actingAs($admin)
        ->delete(route('courses.destroy', $course))
        ->assertRedirect(route('courses.index'));

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});

it('sets the authenticated user as the course owner', function () {
    $user = User::factory()->create();
    $untrustedOwner = User::factory()->create();

    $this->actingAs($user)
        ->post(route('courses.store'), [
            'name' => 'Owned Course',
            'description' => 'Owner test',
            'duration' => '8 weeks',
            'fee' => '500.00',
            'difficulty' => 'Easy',
            'is_active' => '1',
            'user_id' => $untrustedOwner->id,
        ])
        ->assertRedirect(route('courses.index'));

    $this->assertDatabaseHas('courses', [
        'name' => 'Owned Course',
        'user_id' => $user->id,
    ]);
});
