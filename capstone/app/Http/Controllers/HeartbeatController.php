<?php

namespace App\Http\Controllers;

use App\Models\Heartbeat;
use Illuminate\Http\Request;

class HeartbeatController extends Controller
{
    public function index()
    {
        $heartbeats = Heartbeat::latest()->take(20)->get();

        return response()->json($heartbeats);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'serial' => 'required|string',
            'status' => 'required|string',
            'signal' => 'required|integer',
        ]);

        $heartbeat = Heartbeat::create($validated);

        return response()->json($heartbeat, 201);
    }
}