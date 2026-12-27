<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard', function () {
    $user = User::factory()->admin()->create();
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response->assertOk();
});

test('authenticated non-admin users are logged out', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertRedirect(route('login'));
    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('dashboard displays user statistics and recent users', function () {
    $verifiedUser = User::factory()->admin()->create([
        'created_at' => now()->subMonths(2),
    ]);
    $unverifiedUser = User::factory()->unverified()->create([
        'created_at' => now()->subMonth(),
    ]);
    $newUser = User::factory()->create([
        'created_at' => now(),
    ]);

    $this->actingAs($verifiedUser)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('stats.totalUsers', 3)
            ->where('stats.verifiedUsers', 2)
            ->where('stats.unverifiedUsers', 1)
            ->where('stats.newUsersThisMonth', 1)
            ->has('recentUsers', 3)
            ->where('recentUsers.0.id', $newUser->id)
            ->where('recentUsers.0.verified', true)
            ->where('recentUsers.1.id', $unverifiedUser->id)
            ->where('recentUsers.1.verified', false)
            ->where('recentUsers.2.id', $verifiedUser->id)
            ->where('recentUsers.2.verified', true),
        );
});
