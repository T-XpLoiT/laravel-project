<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

test('dashboard lists admin users only', function () {
    $admin = User::factory()->admin()->create();
    $nonAdmin = User::factory()->create();

    $this->actingAs($admin)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->has('adminUsers', 1)
            ->where('adminUsers.0.id', $admin->id)
            ->where('adminUsers.0.email', $admin->email)
            ->missing('adminUsers.1'),
        );

    expect($nonAdmin->is_admin)->toBeFalse();
});

test('guests cannot manage admin users', function () {
    $admin = User::factory()->admin()->create();

    $this->post(route('admin-users.store'), [
        'name' => 'New Admin',
        'email' => 'new-admin@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertRedirect(route('login'));

    $this->patch(route('admin-users.update', $admin), [
        'name' => 'Changed',
        'email' => $admin->email,
    ])->assertRedirect(route('login'));

    $this->delete(route('admin-users.destroy', $admin))->assertRedirect(route('login'));
});

test('non-admin users cannot manage admin users', function () {
    $nonAdmin = User::factory()->create();
    $target = User::factory()->admin()->create();

    $this->actingAs($nonAdmin)
        ->post(route('admin-users.store'), [
            'name' => 'New Admin',
            'email' => 'new-admin@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])
        ->assertRedirect(route('login'));

    $this->assertGuest();
    expect(User::where('email', 'new-admin@example.com')->exists())->toBeFalse();
    expect($target->fresh())->not->toBeNull();
});

test('admins can create an admin user', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('admin-users.store'), [
            'name' => 'Second Admin',
            'email' => 'second-admin@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])
        ->assertRedirect(route('dashboard'))
        ->assertSessionHasNoErrors();

    $created = User::where('email', 'second-admin@example.com')->firstOrFail();

    expect($created->is_admin)->toBeTrue();
    expect($created->email_verified_at)->not->toBeNull();
    expect(Hash::check('password', $created->password))->toBeTrue();

    $this->actingAs($admin)
        ->post(route('admin-users.store'), [
            'name' => 'Duplicate Admin',
            'email' => 'second-admin@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])
        ->assertSessionHasErrors('email');
});

test('creating an admin user validates required fields and password confirmation', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('admin-users.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'password' => 'password',
            'password_confirmation' => 'different',
        ])
        ->assertSessionHasErrors(['name', 'email', 'password']);
});

test('admins can update an admin user without changing the password', function () {
    $admin = User::factory()->admin()->create();
    $target = User::factory()->admin()->create([
        'password' => 'original-password',
    ]);
    $originalPassword = $target->password;

    $this->actingAs($admin)
        ->patch(route('admin-users.update', $target), [
            'name' => 'Updated Admin',
            'email' => 'updated-admin@example.com',
            'password' => '',
            'password_confirmation' => '',
        ])
        ->assertRedirect(route('dashboard'))
        ->assertSessionHasNoErrors();

    $target->refresh();

    expect($target->name)->toBe('Updated Admin');
    expect($target->email)->toBe('updated-admin@example.com');
    expect($target->password)->toBe($originalPassword);
    expect($target->is_admin)->toBeTrue();
});

test('admins can update an admin user password', function () {
    $admin = User::factory()->admin()->create();
    $target = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->patch(route('admin-users.update', $target), [
            'name' => $target->name,
            'email' => $target->email,
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])
        ->assertRedirect(route('dashboard'))
        ->assertSessionHasNoErrors();

    expect(Hash::check('new-password', $target->fresh()->password))->toBeTrue();
});

test('updating an admin user rejects an email already used by another user', function () {
    $admin = User::factory()->admin()->create();
    $target = User::factory()->admin()->create();
    $existing = User::factory()->create();

    $this->actingAs($admin)
        ->patch(route('admin-users.update', $target), [
            'name' => $target->name,
            'email' => $existing->email,
        ])
        ->assertSessionHasErrors('email');
});

test('updating a non-admin user through admin user routes is not found', function () {
    $admin = User::factory()->admin()->create();
    $nonAdmin = User::factory()->create();

    $this->actingAs($admin)
        ->patch(route('admin-users.update', $nonAdmin), [
            'name' => 'Should Not Change',
            'email' => $nonAdmin->email,
        ])
        ->assertNotFound();

    expect($nonAdmin->fresh()->name)->not->toBe('Should Not Change');
});

test('admins can delete another admin user', function () {
    $admin = User::factory()->admin()->create();
    $target = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->delete(route('admin-users.destroy', $target))
        ->assertRedirect(route('dashboard'));

    expect($target->fresh())->toBeNull();
    expect($admin->fresh())->not->toBeNull();
});

test('admins cannot delete their own account through admin user routes', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->delete(route('admin-users.destroy', $admin))
        ->assertRedirect(route('dashboard'))
        ->assertSessionHasNoErrors();

    expect($admin->fresh())->not->toBeNull();
});

test('deleting a non-admin user through admin user routes is not found', function () {
    $admin = User::factory()->admin()->create();
    $nonAdmin = User::factory()->create();

    $this->actingAs($admin)
        ->delete(route('admin-users.destroy', $nonAdmin))
        ->assertNotFound();

    expect($nonAdmin->fresh())->not->toBeNull();
});
