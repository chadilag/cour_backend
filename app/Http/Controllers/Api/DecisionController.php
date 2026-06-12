<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Decision;
use Illuminate\Http\Request;

class DecisionController extends Controller
{
    public function index(Request $request)
    {
        $query = Decision::with(['dossier', 'jurisprudence']);

        if ($request->filled('jurisprudence_id')) {
            $query->where('jurisprudence_id', $request->jurisprudence_id);
        }

        return response()->json($query->latest()->paginate($request->integer('per_page', 15)));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'numero_decision'  => 'required|string',
            'date_decision'    => 'nullable|date',
            'mantouq'          => 'nullable|string',
            'date_session'     => 'nullable|date',
            'date_desistement' => 'nullable|date',
            'dossier_id'       => 'nullable|exists:dossiers,id',
            'jurisprudence_id' => 'nullable|exists:jurisprudences,id',
        ]);

        return response()->json(Decision::create($validated), 201);
    }

    public function show(Decision $decision)
    {
        return response()->json($decision->load(['dossier', 'jurisprudence']));
    }

    public function update(Request $request, Decision $decision)
    {
        $validated = $request->validate([
            'numero_decision'  => 'sometimes|string',
            'date_decision'    => 'nullable|date',
            'mantouq'          => 'nullable|string',
            'date_session'     => 'nullable|date',
            'date_desistement' => 'nullable|date',
        ]);

        $decision->update($validated);

        return response()->json($decision);
    }

    public function destroy(Decision $decision)
    {
        $decision->delete();

        return response()->json(null, 204);
    }
}
