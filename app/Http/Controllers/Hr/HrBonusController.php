<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\HrBonus;
use App\Models\HrEmployee;
use Illuminate\Http\Request;

class HrBonusController extends Controller
{
    public function index()
    {
        $bonuses = HrBonus::with('employee')->latest()->paginate(10);
        return view('hr.bonuses.index', compact('bonuses'));
    }

    public function create()
    {
        $bonus = new HrBonus();
        $employees = HrEmployee::orderBy('name')->get();
        return view('hr.bonuses.create', compact('bonus', 'employees'));
    }

    public function store(Request $request)
    {
        HrBonus::create($this->validated($request));
        return redirect()->route(
            auth('admin')->check() ? 'admin.hr.bonuses.index' : 'user.hr.bonuses.index'
        )->with('success', __('website.hr.bonuses.created'));
    }

    public function edit(HrBonus $bonus)
    {
        $employees = HrEmployee::orderBy('name')->get();
        return view('hr.bonuses.edit', compact('bonus', 'employees'));
    }

    public function update(Request $request, HrBonus $bonus)
    {
        $bonus->update($this->validated($request));
        return redirect()->route(
            auth('admin')->check() ? 'admin.hr.bonuses.index' : 'user.hr.bonuses.index'
        )->with('success', __('website.hr.bonuses.updated'));
    }

    public function destroy(HrBonus $bonus)
    {
        $bonus->delete();
        return redirect()->route(
            auth('admin')->check() ? 'admin.hr.bonuses.index' : 'user.hr.bonuses.index'
        )->with('success', __('website.hr.bonuses.deleted'));
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'employee_id' => 'required|exists:hr_employees,id',
            'title'       => 'required|string|max:255',
            'type'        => 'required|in:performance,overtime,holiday,commission,other',
            'amount'      => 'required|numeric|min:0',
            'date'        => 'required|date',
            'notes'       => 'nullable|string',
        ]);
    }
}