<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\HrDepartment;
use App\Models\HrEmployee;
use Illuminate\Http\Request;

class HrDepartmentController extends Controller
{
    public function index()
    {
        $departments = HrDepartment::with('manager')->latest()->paginate(10);
        return view('hr.departments.index', compact('departments'));
    }

    public function create()
    {
        $department = new HrDepartment();
        $employees = HrEmployee::orderBy('name')->get();
        return view('hr.departments.create', compact('department', 'employees'));
    }

    public function store(Request $request)
    {
        HrDepartment::create($this->validated($request));
        return redirect()->route(
            auth('admin')->check() ? 'admin.hr.departments.index' : 'user.hr.departments.index'
        )->with('success', __('website.hr.departments.created'));
    }

    public function edit(HrDepartment $department)
    {
        $employees = HrEmployee::orderBy('name')->get();
        return view('hr.departments.edit', compact('department', 'employees'));
    }

    public function update(Request $request, HrDepartment $department)
    {
        $department->update($this->validated($request));
        return redirect()->route(
            auth('admin')->check() ? 'admin.hr.departments.index' : 'user.hr.departments.index'
        )->with('success', __('website.hr.departments.updated'));
    }

    public function destroy(HrDepartment $department)
    {
        $department->delete();
        return redirect()->route(
            auth('admin')->check() ? 'admin.hr.departments.index' : 'user.hr.departments.index'
        )->with('success', __('website.hr.departments.deleted'));
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:active,inactive',
            'manager_id'  => 'nullable|exists:hr_employees,id',
        ]);
    }
}