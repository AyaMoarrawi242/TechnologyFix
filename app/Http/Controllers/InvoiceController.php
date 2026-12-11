<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\RepairOrder;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('repairOrder')->latest()->paginate(10);

        return view('pages.invoices.index', compact('invoices'));
    }

    public function create()
    {
        $invoice = new Invoice();
        $repairOrders = $this->invoiceableOrders();

        return view('pages.invoices.create', [
            'invoice' => $invoice,
            'repairOrders' => $repairOrders,
            'partsCostsByOrder' => $this->partsCostsByOrder($repairOrders),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['parts_cost'] = $this->partsCostForOrder((int) $data['repair_order_id']);
        $data['total_amount'] = ((float) $data['labor_cost']) + ((float) $data['parts_cost']);

        Invoice::create($data);

        return redirect()->route(
            auth('admin')->check() ? 'admin.invoices.index' : 'user.invoices.index'
        )->with('success', __('website.invoices.created'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('repairOrder.device.customer');

        return view('pages.invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $repairOrders = $this->invoiceableOrders($invoice->repair_order_id);

        return view('pages.invoices.edit', [
            'invoice' => $invoice,
            'repairOrders' => $repairOrders,
            'partsCostsByOrder' => $this->partsCostsByOrder($repairOrders),
        ]);
    }

    public function update(Request $request, Invoice $invoice)
    {
        $data = $this->validated($request);
        $data['parts_cost'] = $this->partsCostForOrder((int) $data['repair_order_id']);
        $data['total_amount'] = ((float) $data['labor_cost']) + ((float) $data['parts_cost']);

        $invoice->update($data);

        return redirect()->route(
            auth('admin')->check() ? 'admin.invoices.index' : 'user.invoices.index'
        )->with('success', __('website.invoices.updated'));
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();

        return redirect()->route(
            auth('admin')->check() ? 'admin.invoices.index' : 'user.invoices.index'
        )->with('success', __('website.invoices.deleted'));
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'repair_order_id' => 'required|exists:repair_orders,id',
            'labor_cost' => 'required|numeric|min:0',
            'payment_status' => 'required|in:unpaid,partial,paid',
            'paid_amount' => 'nullable|numeric|min:0',
            'payment_method' => 'required|in:cash,other',
            'payment_notes' => 'nullable|string',
            'paid_at' => 'nullable|date',
        ]);

        // Invoice number is system-generated (INV-0001); never take it from the form.
        unset($data['invoice_number']);

        return $data;
    }

    protected function invoiceableOrders(?int $keepId = null)
    {
        return RepairOrder::query()
            ->with('repairPartUsages')
            ->where(function ($query) use ($keepId) {
                $query->whereIn('status', ['ready', 'delivered']);
                if ($keepId) {
                    $query->orWhere('id', $keepId);
                }
            })
            ->latest()
            ->get();
    }

    /**
     * @param  \Illuminate\Support\Collection<int, RepairOrder>  $repairOrders
     * @return array<int, float>
     */
    protected function partsCostsByOrder($repairOrders): array
    {
        $costs = [];
        foreach ($repairOrders as $order) {
            $costs[(int) $order->id] = $this->sumPartsCost($order);
        }

        return $costs;
    }

    protected function partsCostForOrder(int $repairOrderId): float
    {
        $order = RepairOrder::query()
            ->with('repairPartUsages')
            ->find($repairOrderId);

        if (! $order) {
            throw ValidationException::withMessages([
                'repair_order_id' => __('validation.exists', ['attribute' => __('website.fields.repair_order')]),
            ]);
        }

        return $this->sumPartsCost($order);
    }

    protected function sumPartsCost(RepairOrder $order): float
    {
        return round((float) $order->repairPartUsages->sum(
            fn ($usage) => ((float) $usage->quantity_used) * ((float) $usage->unit_price)
        ), 2);
    }
}
