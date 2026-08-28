<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_adding_a_user_also_creates_an_employee_for_asset_ownership(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post('/users', [
            'name' => 'Neema Joseph',
            'email' => 'neema@example.com',
            'role' => 'storekeeper',
            'password' => 'password123',
        ])->assertRedirect();

        $user = User::where('email', 'neema@example.com')->firstOrFail();
        $employee = Employee::where('user_id', $user->id)->first();

        $this->assertNotNull($employee);
        $this->assertSame('USR-'.str_pad((string) $user->id, 5, '0', STR_PAD_LEFT), $employee->employee_no);
        $this->assertSame('Neema Joseph', $employee->name);
    }
}
