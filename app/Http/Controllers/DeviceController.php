<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Device;

class DeviceController extends Controller
{
    public function index()
    {
        return response()->json(Device::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'name' => 'nullable|string',
            'settings' => 'nullable|array',
        ]);

        $device = Device::create($request->only('type', 'name', 'settings'));

        return response()->json($device, 201);
    }

    public function update(Request $request, Device $device)
    {
        $device->update($request->only('name', 'settings'));

        return response()->json($device);
    }

    public function destroy(Device $device)
    {
        $device->delete();
        return response()->json(null, 204);
    }
}
