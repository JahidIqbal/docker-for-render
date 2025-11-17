<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Preset;

class PresetController extends Controller
{
    public function index()
    {
        return response()->json(Preset::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'devices' => 'required|array',
        ]);

        $preset = Preset::create($request->only('name', 'devices'));

        return response()->json($preset, 201);
    }

    public function show(Preset $preset)
    {
        return response()->json($preset);
    }

    public function destroy(Preset $preset)
    {
        $preset->delete();
        return response()->json(null, 204);
    }
}
