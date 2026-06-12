<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Partie;
use Illuminate\Http\Request;

class PartieController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'        => 'required|string',
            'role'       => 'required|in:طالب,مطلوب',
            'dossier_id' => 'required|exists:dossiers,id',
            'avocat_id'  => 'nullable|exists:avocats,id',
        ]);

        return response()->json(Partie::create($validated)->load('avocat'), 201);
    }

    public function show(Partie $partie)
    {
        return response()->json($partie->load(['dossier', 'avocat']));
    }

    public function update(Request $request, Partie $partie)
    {
        $validated = $request->validate([
            'nom'       => 'sometimes|string',
            'role'      => 'sometimes|in:طالب,مطلوب',
            'avocat_id' => 'nullable|exists:avocats,id',
        ]);

        $partie->update($validated);

        return response()->json($partie->load('avocat'));
    }

    public function destroy(Partie $partie)
    {
        $partie->delete();

        return response()->json(null, 204);
    }
}
