<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SparePart;

class SparePartController extends Controller
{
    public function index()
    {

        $spareParts = SparePart::latest()->paginate(10);
        return view('pages.spare-parts.index', [
            'spareParts' => $spareParts,
            'totalSkus' => SparePart::count(),
            'totalQty' => SparePart::sum('quantity'),
            'stockValue'    => (float) SparePart::query()
                ->selectRaw('COALESCE(SUM(quantity * unit_cost), 0) as v')
                ->value('v'),
            'lowStockCount' => SparePart::whereColumn('quantity', '<=', 'min_quantity')->count(),
        ]);
    }
    public function create()
    {
        $sparePart = new SparePart();
        return view('pages.spare-parts.create', compact('sparePart'));
    }
    public function store(Request $request)
    {
        SparePart::create($this->validated($request));
        return redirect()->route(
            auth('admin')->check() ? 'admin.spare-parts.index' : 'user.spare-parts.index'
        )->with('success', __('website.spare-parts.created'));
    }
    public function show(SparePart $sparePart)
    {
        return view('pages.spare-parts.show', compact('sparePart'));
    }
    public function edit(SparePart $sparePart)
    {
        return view('pages.spare-parts.edit', compact('sparePart'));
    }
    public function update(Request $request, SparePart $sparePart)
    {
        $sparePart->update($this->validated($request));
        return redirect()->route(
            auth('admin')->check() ? 'admin.spare-parts.index' : 'user.spare-parts.index'
        )->with('success', __('website.spare-parts.updated'));
    }
    public function destroy(SparePart $sparePart)
    {
        $sparePart->delete();
        return redirect()->route(
            auth('admin')->check() ? 'admin.spare-parts.index' : 'user.spare-parts.index'
        )->with('success', __('website.spare-parts.deleted'));
    }
    protected function validated(Request $request): array
    {
        return $request->validate([
            'name'          => 'required|string|max:255',
            'sku'           => 'nullable|string|max:255|unique:spare_parts,sku,' . ($request->route('spare_part')?->id ?? 'NULL'),
            'quantity'      => 'required|integer|min:0',
            'min_quantity'  => 'required|integer|min:0',
            'max_quantity'  => 'required|integer|min:1|gte:min_quantity',
            'unit_cost'     => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'status'        => 'required|in:active,inactive',

        ]);
    }
}
