<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dossier;
use App\Models\Recherche;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DossierController extends Controller
{
    /**
     * Liste paginée des dossiers (avec filtres optionnels).
     * GET /api/dossiers
     */
    public function index(Request $request)
    {
        $query = Dossier::with(['tribunal', 'parties.avocat', 'decision']);

        if ($request->filled('gharfa')) {
            $query->where('gharfa', $request->gharfa);
        }
        if ($request->filled('annee')) {
            $query->where('annee_enregistrement', $request->annee);
        }

        return response()->json(
            $query->latest()->paginate($request->integer('per_page', 15))
        );
    }

    /**
     * Détails complets d'un dossier (correspond à l'onglet "تفاصيل الملف").
     * GET /api/dossiers/{id}
     */
    public function show(Dossier $dossier)
    {
        $dossier->load([
            'tribunal',
            'parties.avocat',
            'decision',
            'audiences',
            'procedures',
        ]);

        return response()->json($dossier);
    }

    /**
     * Créer un nouveau dossier.
     * POST /api/dossiers
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'numero_dossier'        => 'required|string',
            'gharfa'                => 'required|in:MDN,APM,AQR,TJR,IDR,IJT,JNN',
            'code_heyat'            => 'nullable|integer|between:1,13',
            'annee_enregistrement'  => 'required|integer|min:2010|max:2026',
            'dossier_appel'         => 'nullable|string',
            'ville'                 => 'nullable|in:Rabat,Sale,Casablanca',
            'type_dossier'          => 'nullable|in:civil,penal',
            'mois_taon'             => 'nullable|integer|between:1,12',
            'annee_taon'            => 'nullable|integer|min:2010|max:2026',
            'tribunal_id'           => 'nullable|exists:tribunaux,id',
        ]);

        $dossier = Dossier::create($validated);

        return response()->json($dossier, 201);
    }

    /**
     * Mettre à jour un dossier.
     * PUT/PATCH /api/dossiers/{id}
     */
    public function update(Request $request, Dossier $dossier)
    {
        $validated = $request->validate([
            'numero_dossier'        => 'sometimes|string',
            'gharfa'                => 'sometimes|in:MDN,APM,AQR,TJR,IDR,IJT,JNN',
            'code_heyat'            => 'nullable|integer|between:1,13',
            'annee_enregistrement'  => 'sometimes|integer|min:2010|max:2026',
            'dossier_appel'         => 'nullable|string',
            'ville'                 => 'nullable|in:Rabat,Sale,Casablanca',
            'type_dossier'          => 'nullable|in:civil,penal',
            'mois_taon'             => 'nullable|integer|between:1,12',
            'annee_taon'            => 'nullable|integer|min:2010|max:2026',
            'statut'                => 'nullable|string',
            'mantouq'               => 'nullable|string',
            'numero_decision'       => 'nullable|string',
            'date_reception_greffe' => 'nullable|date',
            'date_session'          => 'nullable|date',
            'date_desistement'      => 'nullable|date',
            'tribunal_id'           => 'nullable|exists:tribunaux,id',
        ]);

        $dossier->update($validated);

        return response()->json($dossier);
    }

    /**
     * Supprimer un dossier.
     * DELETE /api/dossiers/{id}
     */
    public function destroy(Dossier $dossier)
    {
        $dossier->delete();

        return response()->json(null, 204);
    }

    /**
     * البحث برقم محكمة النقض (SearchPage)
     * POST /api/dossiers/recherche
     *
     * body: { numero_dossier, gharfa, code_heyat, annee }
     */
    public function rechercheParNumero(Request $request)
    {
        $validated = $request->validate([
            'numero_dossier' => 'required|string',
            'gharfa'         => 'nullable|in:MDN,APM,AQR,TJR,IDR,IJT,JNN',
            'code_heyat'     => 'nullable|integer|between:1,13',
            'annee'          => 'required|integer|min:2010|max:2026',
        ]);

        // إنشاء سجل بحث
        Recherche::create([
            'type_recherche' => 'numero_dossier',
            'numero_dossier' => $validated['numero_dossier'],
            'gharfa'         => $validated['gharfa']     ?? null,
            'code_heyat'     => $validated['code_heyat'] ?? null,
            'annee'          => $validated['annee'],
            'utilisateur_id' => Auth::id(),
        ]);

        $query = Dossier::with(['tribunal', 'parties.avocat', 'decision', 'audiences', 'procedures'])
            ->where('numero_dossier', $validated['numero_dossier'])
            ->where('annee_enregistrement', $validated['annee']);

        if (!empty($validated['gharfa'])) {
            $query->where('gharfa', $validated['gharfa']);
        }
        if (!empty($validated['code_heyat'])) {
            $query->where('code_heyat', $validated['code_heyat']);
        }

        $dossier = $query->first();

        if (!$dossier) {
            return response()->json([
                'message' => 'لم يتم العثور على الملف',
            ], 404);
        }

        return response()->json($dossier);
    }

    /**
     * البحث بمراجع الملف الأصلي (SearchRefPage)
     * POST /api/dossiers/recherche-reference
     *
     * body: { mahkama, ville, num, code, year, mois_taon, annee_taon, type_dossier }
     */
    public function rechercheParReference(Request $request)
    {
        $validated = $request->validate([
            'mahkama'      => 'nullable|string',
            'ville'        => 'nullable|in:Rabat,Sale,Casablanca',
            'dossier_appel' => 'required|string',
            'annee_enregistrement' => 'required|integer|min:2010|max:2026',
            'mois_taon'    => 'nullable|integer|between:1,12',
            'annee_taon'   => 'nullable|integer|min:2010|max:2026',
            'type_dossier' => 'nullable|in:civil,penal',
        ]);

        Recherche::create([
            'type_recherche' => 'reference_originale',
            'numero_dossier' => $validated['dossier_appel'],
            'annee'          => $validated['annee_enregistrement'],
            'utilisateur_id' => Auth::id(),
        ]);

        $query = Dossier::with(['tribunal', 'parties.avocat', 'decision', 'audiences', 'procedures'])
            ->where('dossier_appel', $validated['dossier_appel'])
            ->where('annee_enregistrement', $validated['annee_enregistrement']);

        if (!empty($validated['ville'])) {
            $query->where('ville', $validated['ville']);
        }
        if (!empty($validated['type_dossier'])) {
            $query->where('type_dossier', $validated['type_dossier']);
        }
        if (!empty($validated['mois_taon'])) {
            $query->where('mois_taon', $validated['mois_taon']);
        }
        if (!empty($validated['annee_taon'])) {
            $query->where('annee_taon', $validated['annee_taon']);
        }

        $dossier = $query->first();

        if (!$dossier) {
            return response()->json([
                'message' => 'لم يتم العثور على الملف',
            ], 404);
        }

        return response()->json($dossier);
    }
}
