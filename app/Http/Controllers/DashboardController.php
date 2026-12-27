<?php

namespace App\Http\Controllers;

use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with user statistics and recent users.
     */
    public function __invoke(): Response
    {
        $totalUsers = User::count();
        $verifiedUsers = User::whereNotNull('email_verified_at')->count();

        return Inertia::render('Dashboard', [
            'stats' => [
                'totalUsers' => $totalUsers,
                'verifiedUsers' => $verifiedUsers,
                'unverifiedUsers' => $totalUsers - $verifiedUsers,
                'newUsersThisMonth' => User::where('created_at', '>=', now()->startOfMonth())->count(),
            ],
            'recentUsers' => User::query()
                ->latest()
                ->limit(5)
                ->get(['id', 'name', 'email', 'email_verified_at', 'created_at'])
                ->map(fn (User $user): array => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'verified' => $user->email_verified_at !== null,
                    'joinedAt' => $user->created_at?->toIso8601String(),
                ])
                ->values(),
            'adminUsers' => User::query()
                ->where('is_admin', true)
                ->latest()
                ->orderByDesc('id')
                ->get(['id', 'name', 'email', 'created_at'])
                ->map(fn (User $user): array => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'createdAt' => $user->created_at?->toIso8601String(),
                ])
                ->values(),
        ]);
    }
}
