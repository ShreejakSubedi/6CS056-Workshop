<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('handles the complete student lifecycle', function () {
    $studentData = [
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.com',
        'phone' => '555-0100',
        'address' => 'London',
        'date_of_birth' => '1815-12-10',
    ];

    $this->post(route('students.store'), $studentData)
        ->assertRedirect(route('students.index'))
        ->assertSessionHas('success', 'Student Ada Lovelace created successfully!');

    $student = Student::query()->firstOrFail();

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'email' => 'ada@example.com',
    ]);

    $this->get(route('students.index'))
        ->assertOk()
        ->assertSee('student-table-body', false);

    $this->get(route('students.show', $student))
        ->assertOk()
        ->assertSeeText('10 Dec 1815');

    $this->get(route('students.edit', $student))
        ->assertOk()
        ->assertSee('value="1815-12-10"', false);

    $this->put(route('students.update', $student), [
        ...$studentData,
        'name' => 'Augusta Ada King',
    ])->assertRedirect(route('students.show', $student));

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'Augusta Ada King',
        'email' => 'ada@example.com',
    ]);

    $this->delete(route('students.destroy', $student))
        ->assertRedirect(route('students.index'));

    $this->assertDatabaseMissing('students', ['id' => $student->id]);
});

it('rejects missing student fields and duplicate email addresses', function () {
    $this->post(route('students.store'), [])
        ->assertSessionHasErrors(['name', 'email', 'phone']);

    Student::create([
        'name' => 'Existing Student',
        'email' => 'existing@example.com',
        'phone' => '555-0101',
    ]);

    $this->post(route('students.store'), [
        'name' => 'Duplicate Student',
        'email' => 'existing@example.com',
        'phone' => '555-0102',
    ])->assertSessionHasErrors('email');

    $this->assertDatabaseCount('students', 1);
});

it('allows a student to keep their email while updating', function () {
    $student = Student::create([
        'name' => 'Existing Student',
        'email' => 'existing@example.com',
        'phone' => '555-0101',
    ]);

    $this->put(route('students.update', $student), [
        'name' => 'Updated Student',
        'email' => 'existing@example.com',
        'phone' => '555-0103',
    ])->assertRedirect(route('students.show', $student));

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'Updated Student',
        'email' => 'existing@example.com',
    ]);
});

it('returns not found for a missing student', function () {
    $this->get(route('students.show', 9999))->assertNotFound();
});

it('returns paginated student data', function () {
    foreach (range(1, 12) as $number) {
        Student::create([
            'name' => "Student {$number}",
            'email' => "student{$number}@example.com",
            'phone' => "555-{$number}",
        ]);
    }

    $this->getJson(route('students.data', ['page' => 1]))
        ->assertOk()
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 2)
        ->assertJsonCount(10, 'students');

    $this->getJson(route('students.data', ['page' => 2]))
        ->assertOk()
        ->assertJsonPath('current_page', 2)
        ->assertJsonCount(2, 'students');
});

it('searches and paginates student data', function () {
    Student::create([
        'name' => 'John Smith',
        'email' => 'john@example.com',
        'phone' => '555-0100',
    ]);
    Student::create([
        'name' => 'Jane Smith',
        'email' => 'jane@example.com',
        'phone' => '555-0200',
    ]);

    $this->getJson(route('students.data', ['search' => 'john', 'page' => 1]))
        ->assertOk()
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1)
        ->assertJsonCount(1, 'students')
        ->assertJsonFragment(['name' => 'John Smith'])
        ->assertJsonMissing(['name' => 'Jane Smith']);
});
