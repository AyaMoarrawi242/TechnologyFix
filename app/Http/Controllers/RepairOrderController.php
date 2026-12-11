<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RepairOrder;
use App\Models\Device;
use App\Models\HrEmployee;
use App\Models\SparePart;
use App\Models\RepairPartUsage;

class RepairOrderController extends Controller
{
    public function index()
    {
        $repairOrders = RepairOrder::with(['device.customer', 'employee'])->latest()->paginate(10);
        return view('pages.repair-orders.index', compact('repairOrders'));
    }

    public function create()
    {
        $repairOrder = new RepairOrder();
        $devices = Device::with('customer')->latest()->get();
        $employees = HrEmployee::orderBy('name')->get();
        return view('pages.repair-orders.create', compact('repairOrder', 'devices', 'employees'));
    }
    public function store(Request $request)
    {
        RepairOrder::create($this->validated($request));
        return redirect()->route(
            auth('admin')->check() ? 'admin.repair-orders.index' : 'user.repair-orders.index'
        )->with('success', __('website.repair-orders.created'));
    }

    public function show(RepairOrder $repairOrder)
    {
        $repairOrder->load([
            'device.customer',
            'employee',
            'repairStatusLogs',
            'repairPartUsages.sparePart',
            'invoice',
        ]);
        $spareParts  = SparePart::orderBy('name')->get();
        return view('pages.repair-orders.show', compact(['repairOrder', 'spareParts']));
    }
    public function edit(RepairOrder $repairOrder)
    {
        $devices = Device::with('customer')->latest()->get();
        $employees = HrEmployee::orderBy('name')->get();
        return view('pages.repair-orders.edit', compact('repairOrder', 'devices', 'employees'));
    }
    public function update(Request $request, RepairOrder $repairOrder)
    {
        $data = $this->validated($request);

        if ($repairOrder->status !== $data['status']) {
            $repairOrder->repairStatusLogs()->create([
                'status' => $data['status'],
                'note' => __('website.repair-orders.status_updated'),
                'changed_by_user_id' => Auth::id(),
            ]);
            unset($data['status']);
        }

        $repairOrder->update($data);
        return redirect()->route(
            auth('admin')->check() ? 'admin.repair-orders.index' : 'user.repair-orders.index'
        )->with('success', __('website.repair-orders.updated'));
    }
    public function destroy(RepairOrder $repairOrder)
    {
        $repairOrder->delete();
        return redirect()->route(
            auth('admin')->check() ? 'admin.repair-orders.index' : 'user.repair-orders.index'
        )->with('success', __('website.repair-orders.deleted'));
    }
    protected function validated(Request $request): array
    {
        return $request->validate([
            'device_id'            => 'required|exists:devices,id',
            'employee_id'          => 'nullable|exists:hr_employees,id',
            'problem_description'  => 'nullable|string',
            'diagnosis_notes'      => 'nullable|string',
            'work_notes'           => 'nullable|string',
            'status'               => 'required|in:received,diagnosing,waiting_parts,repairing,ready,delivered,cancelled',
            'expected_ready_at'    => 'nullable|date',
            'received_at'          => 'nullable|date',
            'delivered_at'         => 'nullable|date',
        ]);
    }
    public function storePart(Request $request, RepairOrder $repairOrder)
    {
        $data = $request->validate([
            'spare_part_id' => 'required|exists:spare_parts,id',
            'quantity_used' => 'required|integer|min:1',
            'unit_price' => 'nullable|numeric|min:0',
        ]);
        $part = SparePart::findOrFail($data['spare_part_id']);
        if ($part->quantity < $data['quantity_used']) {
            return back()->withError([
                'quantity_used' => __('website.repair-orders.insufficient_stock'),
            ])->withInput();
        }
        $repairOrder->repairPartUsages()->create([
            'spare_part_id' => $part->id,
            'quantity_used' => $data['quantity_used'],
            'unit_price' => $data['unit_price'] ?? $part->selling_price ?? 0,
        ]);
        return back()->with('success', __('website.repair-orders.part_added'));
    }

    public function destroyPart(RepairOrder $repairOrder, RepairPartUsage $usage)
    {
        abort_unless($usage->repair_order_id === $repairOrder->id, 404);
        $usage->sparePart?->increment('quantity', $usage->quantity_used);
        $usage->delete();
        return back()->with('success', __('website.repair-orders.part_removed'));
    }
}
