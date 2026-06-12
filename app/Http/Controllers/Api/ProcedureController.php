<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Procedure;
use Illuminate\Http\Request;

class ProcedureController extends Controller
{
    public function index(Request $request)
    {
        $query = Procedure::with('dossier');

        if ($request->filled('dossier_id')) {
            $query->where('dossier_id', $request->dossier_id);
        }

        return response()->json($query->latest()->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type'        => 'required|string',
            'date'        => 'nullable|date',
            'description' => 'nullable|string',
            'dossier_id'  => 'required|exists:dossiers,id',
        ]);

        return response()->json(Procedure::create($validated), 201);
    }

    public function show(Procedure $procedure)
    {
        return response()->json($procedure->load('dossier'));
    }

    public function update(Request $request, Procedure $procedure)
    {
        $validated = $request->validate([
            'type'        => 'sometimes|string',
            'date'        => 'nullable|date',
            'description' => 'nullable|string',
        ]);

        $procedure->update($validated);

        return response()->json($procedure);
    }

    public function destroy(Procedure $procedure)
    {
        $procedure->delete();

        return response()->json(null, 204);
    }
}
