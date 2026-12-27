<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::query()->firstOrNew([
            'email' => (string) config('admin.email'),
        ]);

        $admin->forceFill([
            'name' => (string) config('admin.name'),
            'password' => (string) config('admin.password'),
            'email_verified_at' => now(),
            'is_admin' => true,
        ])->save();
    }
}
