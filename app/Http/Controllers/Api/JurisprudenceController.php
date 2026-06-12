<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\Jurisprudence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JurisprudenceController extends Controller
{
    /**
     * GET /api/jurisprudences
     * Affiche les compteurs (الاجتهادات القضائية)
     */
    public function index(Request $request)
    {
        $query = Jurisprudence::query();

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        return response()->json($query->get());
    }

    /**
     * GET /api/jurisprudences/{id}
     * Enregistre une consultation et retourne les décisions liées.
     */
    public function show(Jurisprudence $jurisprudence)
    {
        Consultation::create([
            'utilisateur_id'   => Auth::id(),
            'jurisprudence_id' => $jurisprudence->id,
            'date_consultation'=> now(),
        ]);

        return response()->json(
            $jurisprudence->load(['decisions' => function ($q) {
                $q->latest()->paginate(15);
            }])
        );
    }

    /**
     * GET /api/jurisprudences/total
     * مجموع القرارات والأحكام المنشورة (modal)
     */
    public function total()
    {
        return response()->json([
            'total' => Jurisprudence::sum('nombre_decisions'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre'            => 'required|string',
            'type'             => 'required|in:naqd,istiinaf,ibtidaia,taaliiq',
            'nombre_decisions' => 'nullable|integer|min:0',
        ]);

        return response()->json(Jurisprudence::create($validated), 201);
    }

    public function update(Request $request, Jurisprudence $jurisprudence)
    {
        $validated = $request->validate([
            'titre'            => 'sometimes|string',
            'type'             => 'sometimes|in:naqd,istiinaf,ibtidaia,taaliiq',
            'nombre_decisions' => 'nullable|integer|min:0',
        ]);

        $jurisprudence->update($validated);

        return response()->json($jurisprudence);
    }

    public function destroy(Jurisprudence $jurisprudence)
    {
        $jurisprudence->delete();

        return response()->json(null, 204);
    }
}
