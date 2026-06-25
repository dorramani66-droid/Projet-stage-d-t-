<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\ProduitImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProduitController extends Controller
{
    // GET /api/produits - Liste tous les produits avec leurs images
    public function index()
    {
        $produits = Produit::with('images')->get();
        return response()->json($produits);
    }

    // POST /api/produits - Crée un nouveau produit
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
            'categorie' => 'nullable|string|max:100',
            'stock' => 'nullable|integer|min:0',
            'en_promo' => 'nullable|boolean',
            'prix_promo' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $produit = Produit::create($request->all());

        return response()->json($produit, 201);
    }

    // GET /api/produits/{id} - Affiche un produit avec ses images
    public function show($id)
    {
        $produit = Produit::with('images')->findOrFail($id);
        return response()->json($produit);
    }

    // PUT/PATCH /api/produits/{id} - Modifie un produit
    public function update(Request $request, $id)
    {
        $produit = Produit::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nom' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'sometimes|required|numeric|min:0',
            'categorie' => 'nullable|string|max:100',
            'stock' => 'nullable|integer|min:0',
            'en_promo' => 'nullable|boolean',
            'prix_promo' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $produit->update($request->all());

        return response()->json($produit);
    }

    // DELETE /api/produits/{id} - Supprime un produit
    public function destroy($id)
    {
        $produit = Produit::findOrFail($id);
        $produit->delete();

        return response()->json(['message' => 'Produit supprimé avec succès']);
    }
    
    public function uploadImage(Request $request, $id)
    {
        $produit = Produit::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'est_principale' => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $chemin = $request->file('image')->store('produits', 'public');

        $estPrincipale = filter_var($request->est_principale, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) === true;

        if ($estPrincipale) {
            $produit->images()->update(['est_principale' => false]);
        }

        $image = $produit->images()->create([
            'url' => asset('storage/' . $chemin),
            'est_principale' => $estPrincipale,
        ]);

        return response()->json($image, 201);
    }

    // DELETE /api/produits/{id}/images/{imageId} - Supprime une image
    public function deleteImage($id, $imageId)
    {
        $produit = Produit::findOrFail($id);
        $image = $produit->images()->findOrFail($imageId);
        $image->delete();

        return response()->json(['message' => 'Image supprimée avec succès']);
    }
}