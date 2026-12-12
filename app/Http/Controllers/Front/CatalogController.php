<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->where('status', 'active')
            ->whereHas('products', fn ($q) => $q->where('status', 'active'))
            ->orderBy('name')
            ->get();

        $products = Product::query()
            ->with('category')
            ->where('status', 'active')
            ->when(
                $request->filled('category'),
                fn ($q) => $q->where('category_id', $request->integer('category'))
            )
            ->when(
                $request->filled('q'),
                function ($q) use ($request) {
                    $term = '%'.$request->string('q')->trim().'%';
                    $q->where(function ($inner) use ($term) {
                        $inner->where('name', 'like', $term)
                            ->orWhere('description', 'like', $term);
                    });
                }
            )
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('front.catalog.index', compact('products', 'categories'));
    }

    public function show(Product $product): View
    {
        abort_unless($product->status === 'active', 404);

        $product->load('category');

        $related = Product::query()
            ->where('status', 'active')
            ->where('id', '!=', $product->id)
            ->when(
                $product->category_id,
                fn ($q) => $q->where('category_id', $product->category_id)
            )
            ->latest()
            ->limit(4)
            ->get();

        return view('front.catalog.show', compact('product', 'related'));
    }
}
