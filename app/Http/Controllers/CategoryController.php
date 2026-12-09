<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->paginate(10);
        return view('pages.categories.index', compact('categories'));
    }
    public function create()
    {
        $category = new Category();
        return view('pages.categories.create', compact('category'));
    }
    public function store(Request $request)
    {
        Category::create($this->validated($request));
        return redirect()->route(
            auth('admin')->check() ? 'admin.categories.index' : 'user.categories.index'
        )->with('success', __('website.categories.created'));
    }
    public function show(Category $category)
    {
        $category->load('products');
        return view('pages.categories.show', compact('category'));
    }
    public function edit(Category $category)
    {
        return view('pages.categories.edit', compact('category'));
    }
    public function update(Request $request, Category $category)
    {
        $category->update($this->validated($request));
        return redirect()->route(
            auth('admin')->check() ? 'admin.categories.index' : 'user.categories.index'
        )->with('success', __('website.categories.updated'));
    }
    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route(
            auth('admin')->check() ? 'admin.categories.index' : 'user.categories.index'
        )->with('success', __('website.categories.deleted'));
    }
    protected function validated(Request $request): array
    {
        return $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:active,inactive',
        ]);
    }
}
