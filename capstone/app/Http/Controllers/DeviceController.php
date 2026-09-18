<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function index()
    {
        return response()->json(Device::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'serial' => 'required|unique:devices,serial',
            'model' => 'required',
            'status' => 'required',
        ]);

        $device = Device::create($validated);

        return response()->json($device, 201);
    }

    public function show(Device $device)
    {
        return response()->json($device);
    }
}