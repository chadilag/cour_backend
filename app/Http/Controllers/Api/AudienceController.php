<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Audience;
use Illuminate\Http\Request;

class AudienceController extends Controller
{
    /**
     * GET /api/audiences
     * جداول الجلسات — يدعم التصفية بالتاريخ والمحكمة
     */
    public function index(Request $request)
    {
        $query = Audience::with('dossier.tribunal');

        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }
        if ($request->filled('date_debut') && $request->filled('date_fin')) {
            $query->whereBetween('date', [$request->date_debut, $request->date_fin]);
        }

        return response()->json(
            $query->orderBy('date')->paginate($request->integer('per_page', 20))
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date'       => 'required|date',
            'salle'      => 'nullable|string',
            'dossier_id' => 'required|exists:dossiers,id',
        ]);

        return response()->json(Audience::create($validated), 201);
    }

    public function show(Audience $audience)
    {
        return response()->json($audience->load('dossier'));
    }

    public function update(Request $request, Audience $audience)
    {
        $validated = $request->validate([
            'date'  => 'sometimes|date',
            'salle' => 'nullable|string',
        ]);

        $audience->update($validated);

        return response()->json($audience);
    }

    public function destroy(Audience $audience)
    {
        $audience->delete();

        return response()->json(null, 204);
    }
}
