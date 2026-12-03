<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\HrDeducation;
use App\Models\HrEmployee;
use Illuminate\Http\Request;

class HrDeducationController extends Controller
{
    public function index()
    {
        $deducations = HrDeducation::with('employee')->latest()->paginate(10);
        return view('hr.deducations.index', compact('deducations'));
    }

    public function create()
    {
        $deducation = new HrDeducation();
        $employees = HrEmployee::orderBy('name')->get();
        return view('hr.deducations.create', compact('deducation', 'employees'));
    }

    public function store(Request $request)
    {
        HrDeducation::create($this->validated($request));
        return redirect()->route(
            auth('admin')->check() ? 'admin.hr.deducations.index' : 'user.hr.deducations.index'
        )->with('success', __('website.hr.deducations.created'));
    }

    public function edit(HrDeducation $deducation)
    {
        $employees = HrEmployee::orderBy('name')->get();
        return view('hr.deducations.edit', compact('deducation', 'employees'));
    }

    public function update(Request $request, HrDeducation $deducation)
    {
        $deducation->update($this->validated($request));
        return redirect()->route(
            auth('admin')->check() ? 'admin.hr.deducations.index' : 'user.hr.deducations.index'
        )->with('success', __('website.hr.deducations.updated'));
    }

    public function destroy(HrDeducation $deducation)
    {
        $deducation->delete();
        return redirect()->route(
            auth('admin')->check() ? 'admin.hr.deducations.index' : 'user.hr.deducations.index'
        )->with('success', __('website.hr.deducations.deleted'));
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'employee_id' => 'required|exists:hr_employees,id',
            'title'       => 'required|string|max:255',
            'type'        => 'required|in:late,absence,loan,penalty,tax,other',
            'amount'      => 'required|numeric|min:0',
            'date'        => 'required|date',
            'notes'       => 'nullable|string',
        ]);
    }
}
