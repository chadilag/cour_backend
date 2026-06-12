<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Avocat;
use Illuminate\Http\Request;

class AvocatController extends Controller
{
    public function index()
    {
        return response()->json(Avocat::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'       => 'required|string',
            'matricule' => 'required|string|unique:avocats,matricule',
            'telephone' => 'nullable|string',
            'email'     => 'nullable|email',
        ]);

        return response()->json(Avocat::create($validated), 201);
    }

    public function show(Avocat $avocat)
    {
        return response()->json($avocat->load('parties.dossier'));
    }

    public function update(Request $request, Avocat $avocat)
    {
        $validated = $request->validate([
            'nom'       => 'sometimes|string',
            'matricule' => 'sometimes|string|unique:avocats,matricule,' . $avocat->id,
            'telephone' => 'nullable|string',
            'email'     => 'nullable|email',
        ]);

        $avocat->update($validated);

        return response()->json($avocat);
    }

    public function destroy(Avocat $avocat)
    {
        $avocat->delete();

        return response()->json(null, 204);
    }
}
