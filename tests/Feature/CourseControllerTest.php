<?php

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('handles the complete course lifecycle', function () {
    $courseData = [
        'name' => 'Web Development',
        'description' => 'Build web applications.',
        'duration' => '12 weeks',
        'fee' => '1250.00',
        'difficulty' => 'Medium',
        'is_active' => '1',
    ];

    $this->post(route('courses.store'), $courseData)
        ->assertRedirect(route('courses.index'))
        ->assertSessionHas('success', 'Course Web Development created successfully!');

    $course = Course::query()->firstOrFail();

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'fee' => '1250.00',
        'difficulty' => 'Medium',
        'is_active' => 1,
    ]);

    $this->get(route('courses.index'))
        ->assertOk()
        ->assertSeeText('Web Development')
        ->assertSeeText('1,250.00');

    $this->get(route('courses.show', $course))
        ->assertOk()
        ->assertSeeText('Build web applications.');

    $this->get(route('courses.edit', $course))
        ->assertOk()
        ->assertSee('value="1250.00"', false);

    $this->put(route('courses.update', $course), [
        ...$courseData,
        'name' => 'Advanced Web Development',
        'is_active' => '0',
    ])->assertRedirect(route('courses.show', $course));

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'Advanced Web Development',
        'is_active' => 0,
    ]);

    $this->delete(route('courses.destroy', $course))
        ->assertRedirect(route('courses.index'));

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});

it('rejects incomplete course data and unsupported values', function () {
    $this->post(route('courses.store'), [])
        ->assertSessionHasErrors(['name', 'duration', 'fee', 'difficulty']);

    $this->post(route('courses.store'), [
        'name' => 'Invalid Course',
        'duration' => '8 weeks',
        'fee' => '-1.00',
        'difficulty' => 'Expert',
        'is_active' => '1',
    ])->assertSessionHasErrors(['fee', 'difficulty']);

    $this->assertDatabaseCount('courses', 0);
});

it('returns not found for a missing course', function () {
    $this->get(route('courses.show', 9999))->assertNotFound();
});

it('searches only courses owned by a regular user', function () {
    $owner = auth()->user();
    $otherUser = User::factory()->create();

    Course::factory()->for($owner)->create(['name' => 'Laravel Basics']);
    Course::factory()->for($otherUser)->create(['name' => 'Laravel Advanced']);

    $this->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonFragment(['name' => 'Laravel Basics'])
        ->assertJsonMissing(['name' => 'Laravel Advanced']);
});

it('allows an administrator to search every course', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $owner = User::factory()->create();

    Course::factory()->for($owner)->create(['name' => 'Laravel Advanced']);
    Course::factory()->create(['name' => 'Laravel Testing']);

    $this->actingAs($admin)
        ->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertOk()
        ->assertJsonCount(2);
});
