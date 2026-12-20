<?php

use App\Enums\ProjectStatus;
use App\Enums\Role;
use App\Models\Contact;
use App\Models\Project;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

it('mengisi data demo yang cukup untuk pagination', function () {
    $this->seed(DatabaseSeeder::class);

    expect(Project::count())->toBe(60)
        ->and(Contact::count())->toBe(30)
        ->and(User::count())->toBe(12)
        ->and(Project::where('status', ProjectStatus::Published)->count())->toBeGreaterThan(20)
        ->and(Project::where('status', ProjectStatus::Draft)->count())->toBeGreaterThan(0);
});

it('membuat satu admin demo dan satu pengguna demo', function () {
    $this->seed(DatabaseSeeder::class);

    expect(User::where('role', Role::Admin)->count())->toBe(1)
        ->and(User::where('email', 'user@example.com')->first()->role)->toBe(Role::User);
});
