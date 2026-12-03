<?php

use App\Models\User;
use Database\Seeders\AdminUserSeeder;

beforeEach(function () {
    config()->set('admin.name', 'Beheerder');
    config()->set('admin.email', 'admin@example.com');
    config()->set('admin.password', 'secret-password');
});

it('redirects guests to the admin login', function () {
    $this->get('/admin')->assertRedirect(route('filament.admin.auth.login'));
});

it('seeds exactly one admin, also when run twice', function () {
    $this->seed(AdminUserSeeder::class);
    $this->seed(AdminUserSeeder::class);

    expect(User::where('email', 'admin@example.com')->count())->toBe(1);
});

it('refuses to seed an admin without a password', function () {
    config()->set('admin.password', null);

    $this->seed(AdminUserSeeder::class);
})->throws(RuntimeException::class);

it('lets the admin into the panel', function () {
    $this->seed(AdminUserSeeder::class);

    $this->actingAs(User::where('email', 'admin@example.com')->sole())
        ->get('/admin')
        ->assertOk();
});

it('keeps other users out of the panel', function () {
    $this->actingAs(User::factory()->create(['email' => 'iemand@example.com']))
        ->get('/admin')
        ->assertForbidden();
});

it('offers no public registration', function () {
    $this->get('/admin/register')->assertNotFound();
});
