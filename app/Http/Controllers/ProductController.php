<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()->with('category');
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->query('name') . '%');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->query('category_id'));
        }
        return view('pages.products.index', [
            'products'   => $query->latest()->paginate(10)->withQueryString(),
            'categories' => Category::pluck('name', 'id'),
        ]);
    }
    public function create()
    {
        $product = new Product();
        $categories = Category::orderBy('name')->get();
        return view('pages.products.create', compact('product', 'categories'));
    }
    public function store(Request $request)
    {
        Product::create($this->validated($request));
        return redirect()->route(
            auth('admin')->check() ? 'admin.products.index' : 'user.products.index'
        )->with('success', __('website.products.created'));
    }
    public function show(Product $product)
    {
        $product->load('category');
        return view('pages.products.show', compact('product'));
    }
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('pages.products.edit', compact('product', 'categories'));
    }
    public function update(Request $request, Product $product)
    {
        $product->update($this->validated($request));
        return redirect()->route(
            auth('admin')->check() ? 'admin.products.index' : 'user.products.index'
        )->with('success', __('website.products.updated'));
    }
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route(
            auth('admin')->check() ? 'admin.products.index' : 'user.products.index'
        )->with('success', __('website.products.deleted'));
    }
    protected function validated(Request $request): array
    {
        return $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|string|max:255',
            'price'       => 'required|numeric|min:0',
            'quantity'    => 'required|integer|min:0',
            'status'      => 'required|in:active,inactive',
        ]);
    }
}
