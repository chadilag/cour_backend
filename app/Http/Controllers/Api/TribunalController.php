<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tribunal;
use Illuminate\Http\Request;

class TribunalController extends Controller
{
    public function index()
    {
        return response()->json(Tribunal::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'  => 'required|string',
            'type' => 'required|string',
            'ville'=> 'required|string',
        ]);

        return response()->json(Tribunal::create($validated), 201);
    }

    public function show(Tribunal $tribunal)
    {
        return response()->json($tribunal->load('dossiers'));
    }

    public function update(Request $request, Tribunal $tribunal)
    {
        $validated = $request->validate([
            'nom'  => 'sometimes|string',
            'type' => 'sometimes|string',
            'ville'=> 'sometimes|string',
        ]);

        $tribunal->update($validated);

        return response()->json($tribunal);
    }

    public function destroy(Tribunal $tribunal)
    {
        $tribunal->delete();

        return response()->json(null, 204);
    }
}
