<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\RepairOrder;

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
        $repairOrders = RepairOrder::whereIn('status', ['ready', 'delivered'])
            ->latest()
            ->get();
        return view('pages.invoices.create', compact('invoice', 'repairOrders'));
    }
    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['total_amount'] = ($data['labor_cost'] ?? 0) + ($data['parts_cost'] ?? 0);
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
        $repairOrders = RepairOrder::whereIn('status', ['ready', 'delivered'])
            ->orWhere('id', $invoice->repair_order_id)
            ->latest()
            ->get();
        return view('pages.invoices.edit', compact('invoice', 'repairOrders'));
    }
    public function update(Request $request, Invoice $invoice)
    {
        $data = $this->validated($request);
        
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
        return $request->validate([
            'repair_order_id' => 'required|exists:repair_orders,id',
            'invoice_number'  => 'required|string|max:255|unique:invoices,invoice_number,' . ($request->route('invoice')?->id ?? 'NULL'),
            'labor_cost'      => 'required|numeric|min:0',
            'parts_cost'      => 'required|numeric|min:0',
            'payment_status'  => 'required|in:unpaid,partial,paid',
            'paid_amount'     => 'nullable|numeric|min:0',
            'payment_method'  => 'required|in:cash,other',
            'payment_notes'   => 'nullable|string',
            'paid_at'         => 'nullable|date',
        ]);
    }
}
