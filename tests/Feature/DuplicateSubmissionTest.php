<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DuplicateSubmissionTest extends TestCase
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

    public function test_repeated_customer_submission_creates_only_one_record(): void
    {
        $this->actingAs($this->administrator(), 'admin');
        $data = ['name' => 'Test customer'];

        $this->post(route('admin.customers.store'), $data)
            ->assertRedirect(route('admin.customers.index'));

        $this->post(route('admin.customers.store'), $data)
            ->assertRedirect(route('admin.customers.index'));

        $this->assertDatabaseCount('customers', 1);
    }

    public function test_different_submissions_are_not_blocked(): void
    {
        $this->actingAs($this->administrator(), 'admin');

        $this->post(route('admin.customers.store'), ['name' => 'First customer'])
            ->assertSessionHasNoErrors();

        $this->post(route('admin.customers.store'), ['name' => 'Second customer'])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('customers', 2);
    }

    public function test_validation_failure_can_be_retried(): void
    {
        $this->actingAs($this->administrator(), 'admin');

        $this->from(route('admin.customers.create'))
            ->post(route('admin.customers.store'), ['name' => ''])
            ->assertSessionHasErrors('name');

        $this->from(route('admin.customers.create'))
            ->post(route('admin.customers.store'), ['name' => ''])
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('customers', 0);
    }

    public function test_device_identifier_must_be_unique(): void
    {
        $this->actingAs($this->administrator(), 'admin');
        $customer = Customer::create(['name' => 'Test customer']);

        $data = [
            'customer_id'    => $customer->id,
            'device_type'    => 'phone',
            'brand'          => 'Test brand',
            'model'          => 'Test model',
            'serial_or_imei' => 'TEST-001',
        ];

        $this->post(route('admin.devices.store'), $data)
            ->assertSessionHasNoErrors();

        $data['model'] = 'Another model';

        $this->from(route('admin.devices.create'))
            ->post(route('admin.devices.store'), $data)
            ->assertSessionHasErrors('serial_or_imei');

        $this->assertDatabaseCount('devices', 1);
    }
}
