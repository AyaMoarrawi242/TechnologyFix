<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::latest()->paginate(10);
        return view('pages.customers.index', compact('customers'));
    }
    public function validated(Request $request)
    {
        return $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'nullable|email| max:255',
            'phone' => 'nullable|string| max:50',
            'notes' => 'nullable|string',
        ]);
    }
    public function create()
    {
        $customer = new Customer();
        return view('pages.customers.create', compact('customer'));
    }
    public function store(Request $request)
    {
        Customer::create($this->validated($request));
        return redirect()->route(
            auth('admin')->check() ? 'admin.customers.index' : 'user.customers.index'
        )->with('success', __('website.customers.created'));
    }

    public function show(Customer $customer)
    {
        $customer->load('devices');
        return view('pages.customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('pages.customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $customer->update($this->validated($request));
        return redirect()->route(
            auth('admin')->check() ? 'admin.customers.index' : 'user.customers.index'
        )->with('success', __('website.customers.updated'));
    }
    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route(
            auth('admin')->check() ? 'admin.customers.index' : 'user.customers.index'
        )->with('success', __('website.customers.deleted'));
    }
}
