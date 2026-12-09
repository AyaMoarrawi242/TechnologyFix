<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\RepairOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $operationNumber = $request->query('operation_number');

        if (is_string($operationNumber) && trim($operationNumber) !== '') {
            return $this->resolve(trim($operationNumber), flashOnSuccess: false);
        }

        return view('front.tracking');
    }

    public function search(Request $request): View|RedirectResponse
    {
        $data = $request->validate([
            'operation_number' => 'required|string|max:50',
        ]);

        return $this->resolve(trim($data['operation_number']), flashOnSuccess: true);
    }

    private function resolve(string $operationNumber, bool $flashOnSuccess): View|RedirectResponse
    {
        $repairOrder = RepairOrder::with([
            'device.customer',
            'repairStatusLogs' => fn ($query) => $query->orderBy('created_at'),
        ])
            ->where('operation_number', $operationNumber)
            ->first();

        if (!$repairOrder) {
            return redirect()
                ->route('tracking.index')
                ->withInput(['operation_number' => $operationNumber])
                ->with('error', __('website.tracking.not_found'));
        }

        $view = view('front.tracking', [
            'repairOrder' => $repairOrder,
        ]);

        if ($flashOnSuccess) {
            $view->with('success', __('website.tracking.found'));
        }

        return $view;
    }
}