<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\HrDepartment;
use App\Models\HrEmployee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\UniqueConstraintViolationException;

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
        return view('hr.employees.create', compact('employee', 'departments', 'users'));
    }

    public function store(Request $request)
    {
        $this->authorizeEmployee('create');
        $data = $this->validated($request);

        try {
            DB::transaction(function () use ($data) {
                HrEmployee::create($this->accountData($data));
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
        $employee->load(['department', 'user']);
        return view('hr.employees.show', compact('employee'));
    }

    public function edit(HrEmployee $employee)
    {
        $this->authorizeEmployee('update');
        $employee->load('user');
        $departments = HrDepartment::orderBy('name')->get();
        $users = $this->availableUsers();
        return view('hr.employees.edit', compact('employee', 'departments', 'users'));
    }

    public function update(Request $request, HrEmployee $employee)
    {
        $this->authorizeEmployee('update');

        try {
            DB::transaction(function () use ($request, $employee) {
                $employee = HrEmployee::lockForUpdate()->findOrFail($employee->id);
                $data = $this->validated($request, $employee);
                $employee->update($this->accountData($data));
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
        if (!auth('admin')->check()) {
            Gate::authorize('hr.employees.' . $action);
        }
    }

    protected function availableUsers()
    {
        if (!auth('admin')->check()) {
            return collect();
        }

        return User::whereNotIn('id', HrEmployee::whereNotNull('user_id')->select('user_id'))
            ->orderBy('name')->get();
    }

    protected function accountData(array $data): array
    {
        $password = $data['password'] ?? null;
        unset($data['password'], $data['password_confirmation']);

        if ($password) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => $password,
            ]);
            $data['user_id'] = $user->id;
        } elseif (empty($data['user_id'])) {
            unset($data['user_id']);
        }

        return $data;
    }

    protected function validated(Request $request, ?HrEmployee $employee = null): array
    {
        $canManageAccount = auth('admin')->check() && !$employee?->user_id;
        $emailRules = ['required', 'email', 'max:255', Rule::unique('hr_employees', 'email')->ignore($employee?->id)];

        if ($canManageAccount && $request->filled('password')) {
            $emailRules[] = Rule::unique('users', 'email');
        }

        return $request->validate([
            'user_id'       => $canManageAccount
                ? ['nullable', 'integer', 'exists:users,id', Rule::unique('hr_employees', 'user_id')->ignore($employee?->id)]
                : ['prohibited'],
            'password'      => $canManageAccount
                ? ['nullable', Rule::requiredIf(!$employee && !$request->filled('user_id')), 'string', 'min:8', 'confirmed', 'prohibits:user_id']
                : ['prohibited'],
            'password_confirmation' => $canManageAccount ? ['nullable', 'string'] : ['prohibited'],
            'department_id' => 'nullable|exists:hr_departments,id',
            'name'          => 'required|string|max:255',
            'email'         => $emailRules,
            'phone'         => 'nullable|string|max:50',
            'address'       => 'nullable|string',
            'job_title'     => 'nullable|string|max:255',
            'is_manager'    => 'nullable|boolean',
            'hire_date'     => 'nullable|date',
            'salary'        => 'nullable|numeric|min:0',
            'status'        => 'required|in:active,inactive,on_leave,terminated',
            'notes'         => 'nullable|string',
        ]);
    }
}