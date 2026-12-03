<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\HrEmployee;
use App\Models\HrPayroll;
use Illuminate\Http\Request;

class HrPayrollController extends Controller
{
    public function index()
    {
        $payrolls = HrPayroll::with('employee')->latest()->paginate(10);
        return view('hr.payrolls.index', compact('payrolls'));
    }

    public function create()
    {
        $payroll = new HrPayroll();
        $employees = HrEmployee::orderBy('name')->get();
        return view('hr.payrolls.create', compact('payroll', 'employees'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $employee = HrEmployee::findOrFail($data['employee_id']);
        $totals = HrPayroll::totalsFor($employee, (int) $data['year'], (int) $data['month']);
        HrPayroll::create(array_merge($data, $totals));

        return redirect()->route(
            auth('admin')->check() ? 'admin.hr.payrolls.index' : 'user.hr.payrolls.index'
        )->with('success', __('website.hr.payrolls.created'));
    }

    public function show(HrPayroll $payroll)
    {
        $payroll->load('employee');
        return view('hr.payrolls.show', compact('payroll'));
    }

    public function edit(HrPayroll $payroll)
    {
        $employees = HrEmployee::orderBy('name')->get();
        return view('hr.payrolls.edit', compact('payroll', 'employees'));
    }

    public function update(Request $request, HrPayroll $payroll)
    {
        $data = $this->validated($request);
        $employee = HrEmployee::findOrFail($data['employee_id']);
        $totals = HrPayroll::totalsFor($employee, (int) $data['year'], (int) $data['month']);
        $payroll->update(array_merge($data, $totals));

        return redirect()->route(
            auth('admin')->check() ? 'admin.hr.payrolls.index' : 'user.hr.payrolls.index'
        )->with('success', __('website.hr.payrolls.updated'));
    }

    public function destroy(HrPayroll $payroll)
    {
        $payroll->delete();
        return redirect()->route(
            auth('admin')->check() ? 'admin.hr.payrolls.index' : 'user.hr.payrolls.index'
        )->with('success', __('website.hr.payrolls.deleted'));
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'employee_id' => 'required|exists:hr_employees,id',
            'year'        => 'required|integer|min:2000|max:2100',
            'month'       => 'required|integer|min:1|max:12',
            'status'      => 'required|in:draft,paid',
            'paid_at'     => 'nullable|date',
            'notes'       => 'nullable|string',
        ]);
    }
}
