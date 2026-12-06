<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the database only allows one super administrator', function () {
    User::factory()->create(['type' => 'super_admin']);
    User::factory()->count(2)->create(['type' => 'employee']);
    User::factory()->count(2)->create(['type' => 'customer']);

    expect(fn () => User::factory()->create(['type' => 'super_admin']))
        ->toThrow(UniqueConstraintViolationException::class);

    $this->assertDatabaseCount('users', 5);
});

test('an account cannot be promoted when a super administrator already exists', function () {
    User::factory()->create(['type' => 'super_admin']);
    $employee = User::factory()->create(['type' => 'employee']);

    expect(fn () => $employee->update(['type' => 'super_admin']))
        ->toThrow(UniqueConstraintViolationException::class);

    expect($employee->fresh()->type)->toBe('employee');
});

test('seeding keeps the existing super administrator after an email change', function () {
    $admin = User::factory()->create(['type' => 'super_admin']);

    $this->seed(DatabaseSeeder::class);

    expect(User::where('type', 'super_admin')->sole()->is($admin))->toBeTrue();
    $this->assertDatabaseMissing('users', ['email' => 'admin@gmail.com']);
});
