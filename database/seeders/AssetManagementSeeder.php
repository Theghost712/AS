<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Location;
use Illuminate\Database\Seeder;

class AssetManagementSeeder extends Seeder
{
    public function run(): void
    {
        $it = Department::firstOrCreate(['code' => 'IT'], ['name' => 'Information Technology']);
        $hr = Department::firstOrCreate(['code' => 'HR'], ['name' => 'Human Resources']);
        Category::firstOrCreate(['name' => 'Laptops'], ['type' => 'asset']);
        Category::firstOrCreate(['name' => 'Stationery'], ['type' => 'stock']);
        Location::firstOrCreate(['name' => 'Main Store'], ['description' => 'Central asset store']);
        Employee::firstOrCreate(['employee_no' => 'EMP-001'], ['name' => 'Amina Hassan', 'department_id' => $it->id, 'email' => 'amina@example.com']);
        Employee::firstOrCreate(['employee_no' => 'EMP-002'], ['name' => 'Juma Said', 'department_id' => $hr->id, 'email' => 'juma@example.com']);
    }
}
