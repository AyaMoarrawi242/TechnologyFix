<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\RepairOrder;
use App\Models\SparePart;
use App\Models\HrEmployee;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{

    public function index()
    {
        $user = Auth::guard('web')->user();

        $employee = HrEmployee::where('user_id', $user->id)->first();

        $myOrdersQuery = RepairOrder::query()
            ->when($employee, fn($q) => $q->where('employee_id', $employee->id));

        return view('dashboard.users.index', [
            'user'                => $user,
            'employee'            => $employee,

            'customersCount'      => Customer::count(),
            'repairOrdersCount'   => RepairOrder::count(),
            'myOrdersCount'       => (clone $myOrdersQuery)->count(),
            'myReadyCount'        => (clone $myOrdersQuery)->where('status', 'ready')->count(),
            'myRepairingCount'    => (clone $myOrdersQuery)->where('status', 'repairing')->count(),

            'todayOrders'         => RepairOrder::whereDate('created_at', today())->count(),

            'lowStockParts'       => SparePart::where('quantity', '<=', 5)
                ->where('status', 'active')
                ->orderBy('quantity')
                ->take(5)
                ->get(),

            'myRecentOrders'      => $myOrdersQuery
                ->with(['device.customer'])
                ->latest()
                ->take(8)
                ->get(),

            'recentOrders'        => RepairOrder::with(['device.customer'])
                ->latest()
                ->take(8)
                ->get(),
        ]);
    }
}
