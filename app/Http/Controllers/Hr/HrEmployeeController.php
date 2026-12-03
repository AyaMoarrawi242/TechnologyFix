<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\HrDepartment;
use App\Models\HrEmployee;
use App\Models\User;
use Illuminate\Http\Request;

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
        return view('hr.employees.create', compact('employee', 'departments', 'users'));
    }

    public function store(Request $request)
    {
        HrEmployee::create($this->validated($request));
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
        $departments = HrDepartment::orderBy('name')->get();
        $users = User::orderBy('name')->get();
        return view('hr.employees.edit', compact('employee', 'departments', 'users'));
    }

    public function update(Request $request, HrEmployee $employee)
    {
        $employee->update($this->validated($request));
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

    protected function validated(Request $request): array
    {
        return $request->validate([
            'user_id'       => 'nullable|exists:users,id',
            'department_id' => 'nullable|exists:hr_departments,id',
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|max:255',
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