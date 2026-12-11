<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\HrEmployee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class HrEmployeeAccountTest extends TestCase
{
    use RefreshDatabase;

    protected function administrator(): Admin
    {
        return Admin::create([
            'name'        => 'Test admin',
            'email'       => 'admin@example.test',
            'password'    => 'test-password',
            'super_admin' => true,
        ]);
    }

    protected function employeeData(array $changes = []): array
    {
        return array_merge([
            'name'                  => 'Test employee',
            'email'                 => 'employee@example.test',
            'status'                => 'active',
            'password'              => 'employee-password',
            'password_confirmation' => 'employee-password',
        ], $changes);
    }

    public function test_admin_can_create_employee_and_login_account(): void
    {
        $admin = $this->administrator();

        $this->actingAs($admin, 'admin')
            ->post(route('admin.hr.employees.store'), $this->employeeData())
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.hr.employees.index'));

        $employee = HrEmployee::where('email', 'employee@example.test')->firstOrFail();
        $user = $employee->user;

        $this->assertNotNull($user);
        $this->assertSame($employee->email, $user->email);
        $this->assertTrue(Hash::check('employee-password', $user->password));
        $this->assertDatabaseCount('users', 1);

        auth('admin')->logout();
        auth()->shouldUse('web');

        $this->post(route('user.login.store'), [
            'email'    => $user->email,
            'password' => 'employee-password',
        ])->assertRedirect(route('user.dashboard'));

        $this->assertAuthenticatedAs($user, 'web');
    }

    public function test_invalid_password_does_not_create_an_account_or_employee(): void
    {
        $this->actingAs($this->administrator(), 'admin')
            ->from(route('admin.hr.employees.create'))
            ->post(route('admin.hr.employees.store'), $this->employeeData([
                'password_confirmation' => 'different-password',
            ]))
            ->assertSessionHasErrors('password');

        $this->assertDatabaseCount('hr_employees', 0);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_admin_can_link_an_existing_unlinked_account(): void
    {
        $user = User::factory()->create();

        $this->actingAs($this->administrator(), 'admin')
            ->post(route('admin.hr.employees.store'), $this->employeeData([
                'email'                 => $user->email,
                'user_id'               => $user->id,
                'password'              => null,
                'password_confirmation' => null,
            ]))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('hr_employees', ['user_id' => $user->id]);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_admin_can_create_a_login_for_an_existing_employee(): void
    {
        $employee = HrEmployee::create([
            'name'   => 'Existing employee',
            'email'  => 'employee@example.test',
            'status' => 'active',
        ]);

        $this->actingAs($this->administrator(), 'admin')
            ->put(route('admin.hr.employees.update', $employee), $this->employeeData())
            ->assertSessionHasNoErrors();

        $this->assertNotNull($employee->fresh()->user_id);
        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('hr_employees', 1);
    }

    public function test_linked_account_cannot_be_assigned_to_another_employee(): void
    {
        $user = User::factory()->create();
        HrEmployee::create([
            'name'    => 'Existing employee',
            'email'   => $user->email,
            'status'  => 'active',
            'user_id' => $user->id,
        ]);

        $this->actingAs($this->administrator(), 'admin')
            ->post(route('admin.hr.employees.store'), $this->employeeData([
                'user_id'               => $user->id,
                'password'              => null,
                'password_confirmation' => null,
            ]))
            ->assertSessionHasErrors('user_id');

        $this->assertDatabaseCount('hr_employees', 1);
    }
}
