<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RepairOrder;
class TrackingController extends Controller
{
    public function index()
    {
        return view('front.tracking');
    }

    public function search(Request $request)
    {
        $data = $request->validate([
            'operation_number' => 'required|string|max:50',
        ]);

        $repairOrder = RepairOrder::with(['device.customer', 'repairStatusLogs'])
            ->where('operation_number', $data['operation_number'])
            ->first();

        if (!$repairOrder) {
            return redirect()
                ->route('tracking.index')
                ->with('error', __('website.tracking.not_found'));
        }

        return view('front.tracking', [
            'repairOrder' => $repairOrder,
        ])->with('success', __('website.tracking.found'));
    }
}
