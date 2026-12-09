<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\HrEmployee;
use App\Models\HrLeaveRequest;
use Illuminate\Http\Request;

class HrLeaveRequestController extends Controller
{
    public function index()
    {
        $leaveRequests = HrLeaveRequest::with('employee')->latest()->paginate(10);
        return view('hr.leave-requests.index', compact('leaveRequests'));
    }

    public function create()
    {
        $leaveRequest = new HrLeaveRequest();
        $employees = HrEmployee::orderBy('name')->get();
        return view('hr.leave-requests.create', compact('leaveRequest', 'employees'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['days'] = HrLeaveRequest::calculateDays($data['start_date'], $data['end_date']);
        HrLeaveRequest::create($data);

        return redirect()->route(
            auth('admin')->check() ? 'admin.hr.leave-requests.index' : 'user.hr.leave-requests.index'
        )->with('success', __('website.hr.leave-requests.created'));
    }

    public function show(HrLeaveRequest $leaveRequest)
    {
        $leaveRequest->load('employee');
        return view('hr.leave-requests.show', compact('leaveRequest'));
    }

    public function edit(HrLeaveRequest $leaveRequest)
    {
        $employees = HrEmployee::orderBy('name')->get();
        return view('hr.leave-requests.edit', compact('leaveRequest', 'employees'));
    }

    public function update(Request $request, HrLeaveRequest $leaveRequest)
    {
        $data = $this->validated($request);
        $data['days'] = HrLeaveRequest::calculateDays($data['start_date'], $data['end_date']);
        $leaveRequest->update($data);

        return redirect()->route(
            auth('admin')->check() ? 'admin.hr.leave-requests.index' : 'user.hr.leave-requests.index'
        )->with('success', __('website.hr.leave-requests.updated'));
    }

    public function destroy(HrLeaveRequest $leaveRequest)
    {
        $leaveRequest->delete();
        return redirect()->route(
            auth('admin')->check() ? 'admin.hr.leave-requests.index' : 'user.hr.leave-requests.index'
        )->with('success', __('website.hr.leave-requests.deleted'));
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'employee_id'  => 'required|exists:hr_employees,id',
            'type'         => 'required|in:annual,sick,unpaid,emergency',
            'status'       => 'required|in:pending,approved,rejected',
            'start_date'   => 'required|date',
            'end_date'     => 'required|date|after_or_equal:start_date',
            'reason'       => 'nullable|string',
            'reviewed_at'  => 'nullable|date',
            'review_notes' => 'nullable|string',
        ]);
    }
}
