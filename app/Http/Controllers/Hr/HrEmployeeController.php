<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\HrDepartment;
use App\Models\HrEmployee;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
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
        $this->authorizeEmployee('create');

        $employee = new HrEmployee();
        $departments = HrDepartment::orderBy('name')->get();
        $users = $this->availableUsers();
        $roles = Role::orderBy('name')->get();

        return view('hr.employees.create', compact('employee', 'departments', 'users', 'roles'));
    }

    public function store(Request $request)
    {
        $this->authorizeEmployee('create');

        try {
            DB::transaction(function () use ($request) {
                $data = $this->validated($request);
                $data = $this->attachUserAccount($request, $data);
                $employee = HrEmployee::create($data);
                $this->syncUserAccess($request, $employee->user_id);
            });
        } catch (UniqueConstraintViolationException $exception) {
            throw ValidationException::withMessages([
                'email' => __('website.hr.employees.account_conflict'),
            ]);
        }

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
        $this->authorizeEmployee('update');

        $employee->load('user.roles');
        $departments = HrDepartment::orderBy('name')->get();
        $users = $this->availableUsers($employee);
        $roles = Role::orderBy('name')->get();

        return view('hr.employees.edit', compact('employee', 'departments', 'users', 'roles'));
    }

    public function update(Request $request, HrEmployee $employee)
    {
        $this->authorizeEmployee('update');

        try {
            DB::transaction(function () use ($request, $employee) {
                $employee = HrEmployee::lockForUpdate()->findOrFail($employee->id);
                $data = $this->validated($request, $employee);
                $data = $this->attachUserAccount($request, $data, $employee);
                $employee->update($data);
                $this->syncUserAccess($request, $employee->fresh()->user_id);
            });
        } catch (UniqueConstraintViolationException $exception) {
            throw ValidationException::withMessages([
                'email' => __('website.hr.employees.account_conflict'),
            ]);
        }

        return redirect()->route(
            auth('admin')->check() ? 'admin.hr.employees.index' : 'user.hr.employees.index'
        )->with('success', __('website.hr.employees.updated'));
    }

    public function destroy(HrEmployee $employee)
    {
        $this->authorizeEmployee('delete');
        $employee->delete();

        return redirect()->route(
            auth('admin')->check() ? 'admin.hr.employees.index' : 'user.hr.employees.index'
        )->with('success', __('website.hr.employees.deleted'));
    }

    protected function authorizeEmployee(string $action): void
    {
        if (! auth('admin')->check()) {
            Gate::authorize('hr.employees.' . $action);
        }
    }

    protected function availableUsers(?HrEmployee $employee = null)
    {
        if (! auth('admin')->check()) {
            return collect();
        }

        $linkedQuery = HrEmployee::query()
            ->whereNotNull('user_id')
            ->when($employee?->user_id, fn ($q) => $q->where('user_id', '!=', $employee->user_id))
            ->select('user_id');

        return User::query()
            ->whereNotIn('id', $linkedQuery)
            ->orderBy('name')
            ->get();
    }

    protected function validated(Request $request, ?HrEmployee $employee = null): array
    {
        $canManageAccount = auth('admin')->check() && blank($employee?->user_id);
        $creatingAccount = $canManageAccount
            && blank($request->input('user_id'))
            && (
                $request->filled('password')
                || $request->boolean('create_user_account')
                || ! $employee
            );

        $emailRules = [
            'required',
            'email',
            'max:255',
            Rule::unique('hr_employees', 'email')->ignore($employee?->id),
        ];

        if ($creatingAccount) {
            $emailRules[] = Rule::unique('users', 'email');
        }

        $data = $request->validate([
            'user_id' => $canManageAccount
                ? [
                    'nullable',
                    'integer',
                    'exists:users,id',
                    Rule::unique('hr_employees', 'user_id')->ignore($employee?->id),
                    Rule::prohibitedIf($request->filled('password') || $request->boolean('create_user_account')),
                ]
                : ['prohibited'],
            'department_id' => 'nullable|exists:hr_departments,id',
            'name' => 'required|string|max:255',
            'email' => $emailRules,
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'job_title' => 'nullable|string|max:255',
            'is_manager' => 'nullable|boolean',
            'hire_date' => 'nullable|date',
            'salary' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive,on_leave,terminated',
            'notes' => 'nullable|string',
            'create_user_account' => $canManageAccount ? 'sometimes|boolean' : ['prohibited'],
            'password' => $canManageAccount
                ? [
                    'nullable',
                    Rule::requiredIf(
                        $canManageAccount
                        && blank($request->input('user_id'))
                        && (! $employee || $request->boolean('create_user_account'))
                    ),
                    'string',
                    'min:8',
                    'confirmed',
                    'prohibits:user_id',
                ]
                : ['prohibited'],
            'roles' => auth('admin')->check() ? 'nullable|array' : ['prohibited'],
            'roles.*' => 'integer|exists:roles,id',
            'super_admin' => auth('admin')->check() ? 'sometimes|boolean' : ['prohibited'],
        ]);

        unset(
            $data['create_user_account'],
            $data['password'],
            $data['password_confirmation'],
            $data['roles'],
            $data['super_admin'],
        );

        $data['is_manager'] = $request->boolean('is_manager');

        if (! $canManageAccount) {
            unset($data['user_id']);
        } elseif (empty($data['user_id'])) {
            unset($data['user_id']);
        }

        return $data;
    }

    protected function attachUserAccount(Request $request, array $data, ?HrEmployee $employee = null): array
    {
        $canManageAccount = auth('admin')->check() && blank($employee?->user_id);

        if (! $canManageAccount) {
            return $data;
        }

        // Create a login when a password is provided (or create-account was checked).
        $shouldCreate = blank($data['user_id'] ?? null)
            && ($request->filled('password') || $request->boolean('create_user_account'));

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
        if (! auth('admin')->check() || ! $userId) {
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
