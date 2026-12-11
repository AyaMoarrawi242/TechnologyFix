<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\HrDepartment;
use App\Models\HrEmployee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Melbedran\RolePermession\Models\Role;

class HrEmployeeController extends Controller
{
    public function index()
    {
        $employees = HrEmployee::with('department')->latest()->paginate(10);
        return view('hr.employees.index', compact('employees'));
    }

    public function create()
    {
        $employee = new HrEmployee();
        $departments = HrDepartment::orderBy('name')->get();
        $users = User::orderBy('name')->get();
        $roles = Role::orderBy('name')->get();

        return view('hr.employees.create', compact('employee', 'departments', 'users', 'roles'));
    }

    public function store(Request $request)
    {
        DB::transaction(function () use ($request) {
            $data = $this->validated($request);
            $data = $this->attachUserAccount($request, $data);
            $employee = HrEmployee::create($data);
            $this->syncUserAccess($request, $employee->user_id);
        });

        return redirect()->route(
            auth('admin')->check() ? 'admin.hr.employees.index' : 'user.hr.employees.index'
        )->with('success', __('website.hr.employees.created'));
    }

    public function show(HrEmployee $employee)
    {
        $employee->load(['department', 'user.roles']);
        return view('hr.employees.show', compact('employee'));
    }

    public function edit(HrEmployee $employee)
    {
        $employee->load('user.roles');
        $departments = HrDepartment::orderBy('name')->get();
        $users = User::orderBy('name')->get();
        $roles = Role::orderBy('name')->get();

        return view('hr.employees.edit', compact('employee', 'departments', 'users', 'roles'));
    }

    public function update(Request $request, HrEmployee $employee)
    {
        DB::transaction(function () use ($request, $employee) {
            $data = $this->validated($request, $employee);
            $data = $this->attachUserAccount($request, $data, $employee);
            $employee->update($data);
            $this->syncUserAccess($request, $employee->fresh()->user_id);
        });

        return redirect()->route(
            auth('admin')->check() ? 'admin.hr.employees.index' : 'user.hr.employees.index'
        )->with('success', __('website.hr.employees.updated'));
    }

    public function destroy(HrEmployee $employee)
    {
        $employee->delete();
        return redirect()->route(
            auth('admin')->check() ? 'admin.hr.employees.index' : 'user.hr.employees.index'
        )->with('success', __('website.hr.employees.deleted'));
    }

    protected function validated(Request $request, ?HrEmployee $employee = null): array
    {
        $creatingAccount = $request->boolean('create_user_account')
            && blank($request->input('user_id'))
            && (! $employee || blank($employee->user_id));

        $data = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'department_id' => 'nullable|exists:hr_departments,id',
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::when(
                    $creatingAccount,
                    Rule::unique('users', 'email'),
                ),
            ],
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'job_title' => 'nullable|string|max:255',
            'is_manager' => 'nullable|boolean',
            'hire_date' => 'nullable|date',
            'salary' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive,on_leave,terminated',
            'notes' => 'nullable|string',
            'create_user_account' => 'sometimes|boolean',
            'password' => [
                Rule::requiredIf($creatingAccount),
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
            'roles' => 'nullable|array',
            'roles.*' => 'integer|exists:roles,id',
            'super_admin' => 'sometimes|boolean',
        ]);

        unset(
            $data['create_user_account'],
            $data['password'],
            $data['password_confirmation'],
            $data['roles'],
            $data['super_admin'],
        );

        $data['is_manager'] = $request->boolean('is_manager');

        return $data;
    }

    protected function attachUserAccount(Request $request, array $data, ?HrEmployee $employee = null): array
    {
        $shouldCreate = $request->boolean('create_user_account')
            && blank($data['user_id'] ?? null)
            && (! $employee || blank($employee->user_id));

        if (! $shouldCreate) {
            return $data;
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $request->input('password'),
            'super_admin' => $request->boolean('super_admin'),
        ]);

        $data['user_id'] = $user->id;

        return $data;
    }

    protected function syncUserAccess(Request $request, ?int $userId): void
    {
        if (! $userId) {
            return;
        }

        $user = User::query()->find($userId);
        if (! $user) {
            return;
        }

        $user->roles()->sync($request->input('roles', []));
        $user->super_admin = $request->boolean('super_admin');
        $user->save();
    }
}
