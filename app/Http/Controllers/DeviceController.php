<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Device;
use App\Models\Customer;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\UniqueConstraintViolationException;

class DeviceController extends Controller
{
    public function index()
    {
        $devices = Device::with('customer')->latest()->paginate(10);
        return view('pages.devices.index', compact('devices'));
    }
    public function create()
    {
        $device = new Device();
        $customers = Customer::orderBy('name')->get();
        return view('pages.devices.create', compact('device', 'customers'));
    }
    public function store(Request $request)
    {
        try {
            Device::create($this->validated($request));
        } catch (UniqueConstraintViolationException $exception) {
            throw ValidationException::withMessages([
                'serial_or_imei' => __('validation.unique', ['attribute' => __('website.fields.serial_or_imei')]),
            ]);
        }
        return redirect()->route(
            auth('admin')->check() ? 'admin.devices.index' : 'user.devices.index'
        )->with('success', __('website.devices.created'));
    }

    public function show(Device $device)
    {
        $device->load(['customer', 'repairOrders']);
        return view('pages.devices.show', compact('device'));
    }

    public function edit(Device $device)
    {
        $customers = Customer::orderBy('name')->get();
        return view('pages.devices.edit', compact('device', 'customers'));
    }

    public function update(Request $request, Device $device)
    {
        try {
            $device->update($this->validated($request));
        } catch (UniqueConstraintViolationException $exception) {
            throw ValidationException::withMessages([
                'serial_or_imei' => __('validation.unique', ['attribute' => __('website.fields.serial_or_imei')]),
            ]);
        }
        return redirect()->route(
            auth('admin')->check() ? 'admin.devices.index' : 'user.devices.index'
        )->with('success', __('website.devices.updated'));
    }
    public function destroy(Device $device)
    {
        $device->delete();
        return redirect()->route(
            auth('admin')->check() ? 'admin.devices.index' : 'user.devices.index'
        )->with('success', __('website.devices.deleted'));
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'customer_id'    => 'required|exists:customers,id',
            'device_type'    => 'required|in:laptop,phone,other',
            'brand'          => 'required|string|max:255',
            'model'          => 'required|string|max:255',
            'serial_or_imei' => ['nullable', 'string', 'max:255', Rule::unique('devices', 'serial_or_imei')->ignore($request->route('device')?->id)],
            'notes'          => 'nullable|string',
        ]);
    }
}
