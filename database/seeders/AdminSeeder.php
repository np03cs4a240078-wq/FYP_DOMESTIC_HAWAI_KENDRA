<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Creates (or resets) the default administrator account.
 * Run on its own with: php artisan db:seed --class=AdminSeeder
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->firstOrNew(['email' => 'admin@hawaikendra.com']);

        $admin->name = 'Administrator';
        $admin->password = 'admin123';
        $admin->is_admin = true;
        $admin->save();
    }
}
