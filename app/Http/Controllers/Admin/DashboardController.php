<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\HrEmployee;
use App\Models\RepairOrder;
use App\Models\Customer;
use App\Models\SparePart;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\HrLeaveRequest;
use App\Models\Device;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{

    public function index()
    {
        $ordersByStatus = RepairOrder::query()
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');
        //pluck('value', 'key')
        //         [
        //     'received'  => 5,
        //     'repairing' => 3,
        //     'ready'     => 7,
        //     'delivered' => 4,
        // ]
        //$ordersByStatus['received'] = 5 
        return view('dashboard.admins.index', [
            'customersCount'      => Customer::count(),
            'devicesCount'        => Device::count(),
            'repairOrdersCount'   => RepairOrder::count(),
            'invoicesCount'       => Invoice::count(),
            'employeesCount'      => HrEmployee::count(),
            'productsCount'       => Product::count(),

            'ordersReceived'      => $ordersByStatus['received'] ?? 0,
            'ordersRepairing'     => $ordersByStatus['repairing'] ?? 0,
            'ordersReady'         => $ordersByStatus['ready'] ?? 0,
            'ordersDelivered'     => $ordersByStatus['delivered'] ?? 0,
            'ordersWaitingParts'  => $ordersByStatus['waiting_parts'] ?? 0,

            'todayOrders'         => RepairOrder::whereDate('created_at', today())->count(),
            'todayRevenue'        => Invoice::whereDate('created_at', today())->sum('total_amount'),
            'monthRevenue'        => Invoice::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('total_amount'),
            'unpaidInvoices'      => Invoice::where('payment_status', '!=', 'paid')->count(),

            'lowStockParts'       => SparePart::where('quantity', '<=', 5)
                ->where('status', 'active')
                ->orderBy('quantity')
                ->take(8)
                ->get(),
            //orderBy  من الأقل للأعلى
            'pendingLeaves'       => HrLeaveRequest::with('employee')
                ->where('status', 'pending')
                ->latest()
                ->take(5)
                ->get(),

            'recentOrders'        => RepairOrder::with(['device.customer', 'employee'])
                ->latest()
                ->take(8)
                ->get(),

            'ordersByStatus'      => $ordersByStatus,
        ]);
    }
}
