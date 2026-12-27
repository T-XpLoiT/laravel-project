<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\StoreAdminUserRequest;
use App\Http\Requests\Admin\UpdateAdminUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminUserController extends Controller
{
    /**
     * Create a new admin user.
     */
    public function store(StoreAdminUserRequest $request): RedirectResponse
    {
        $adminUser = new User;

        $adminUser->forceFill([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'password' => $request->validated('password'),
            'email_verified_at' => now(),
            'is_admin' => true,
        ])->save();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Admin user created.')]);

        return to_route('dashboard');
    }

    /**
     * Update an existing admin user.
     */
    public function update(UpdateAdminUserRequest $request, User $adminUser): RedirectResponse
    {
        abort_unless($adminUser->is_admin, 404);

        $attributes = [
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
        ];

        if ($request->filled('password')) {
            $attributes['password'] = $request->validated('password');
        }

        $adminUser->forceFill($attributes)->save();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Admin user updated.')]);

        return to_route('dashboard');
    }

    /**
     * Delete an admin user.
     */
    public function destroy(Request $request, User $adminUser): RedirectResponse
    {
        abort_unless($adminUser->is_admin, 404);

        if ($request->user()?->is($adminUser)) {
            Inertia::flash('toast', ['type' => 'error', 'message' => __('You cannot delete your own account.')]);

            return to_route('dashboard');
        }

        $adminUser->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Admin user deleted.')]);

        return to_route('dashboard');
    }
}
