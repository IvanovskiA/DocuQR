<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed the first admin user from the DocuQR plan.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'ana@example.com'],
            [
                'name' => 'Ана',
                'password' => 'password',
                'role' => 'admin',
            ],
        );
    }
}
