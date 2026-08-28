<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Employee;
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
        $this->call(AssetManagementSeeder::class);

        $admin = User::updateOrCreate([
            'email' => 'admin@migastl.com',
        ], [
            'name' => 'System Administrator',
            'role' => 'admin',
            'password' => '@migar712',
        ]);

        Employee::updateOrCreate(['user_id' => $admin->id], [
            'employee_no' => 'USR-'.str_pad((string) $admin->id, 5, '0', STR_PAD_LEFT),
            'name' => $admin->name,
            'email' => $admin->email,
            'status' => 'active',
        ]);
    }
}
