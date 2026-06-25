<?php

namespace App\Http\Controllers;

use App\Models\ClientPotentielle;
use Illuminate\Http\Request;

class ClientPotentielleController extends Controller
{
    /**
     * 1. GET /api/clients-potentiels -> Afficher tous les clients
     */
    public function index()
    {
        return response()->json(ClientPotentielle::all(), 200);
    }

    /**
     * 2. POST /api/clients-potentiels -> Ajouter un nouveau client
     */
    public function store(Request $request)
    {
        // Validation des données obligatoires
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:client_potentielles,email',
            'status' => 'required|string',
            'secteur' => 'nullable|string',
            'interet_potentielle' => 'nullable|string',
            'source' => 'nullable|string',
            'estimations_valeur' => 'nullable|numeric',
            'probabilite_reussi' => 'nullable|integer',
            'notes' => 'nullable|string',
        ]);

        // Création dans la base de données
        $client = ClientPotentielle::create($validatedData);

        return response()->json($client, 201); // 201 = Ressource créée avec succès
    }

    /**
     * 3. GET /api/clients-potentiels/{id} -> Afficher un seul client spécifique
     */
    public function show($id)
    {
        $client = ClientPotentielle::find($id);

        if (!$client) {
            return response()->json(['message' => 'Client non trouvé'], 404);
        }

        return response()->json($client, 200);
    }

    /**
     * 4. PUT /api/clients-potentiels/{id} -> Modifier un client
     */
    public function update(Request $request, $id)
    {
        $client = ClientPotentielle::find($id);

        if (!$client) {
            return response()->json(['message' => 'Client non trouvé'], 404);
        }

        $client->update($request->all());

        return response()->json($client, 200);
    }

    /**
     * 5. DELETE /api/clients-potentiels/{id} -> Supprimer un client
     */
    public function destroy($id)
    {
        $client = ClientPotentielle::find($id);

        if (!$client) {
            return response()->json(['message' => 'Client non trouvé'], 404);
        }

        $client->delete();

        return response()->json(['message' => 'Client supprimé avec succès'], 200);
    }
}