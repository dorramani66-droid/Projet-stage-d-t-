<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CataloguePdfService
{
    public function genererCataloguePdf(array $produits, string $titre = 'Catalogue'): string
    {
        $html = view('catalogues.template', [
            'titre' => $titre,
            'produits' => $produits,
        ])->render();

        $pdf = Pdf::loadHTML($html)
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => false,
            ]);

        $nomFichier = 'catalogues/' . Str::slug($titre) . '-' . now()->format('Ymd-His') . '.pdf';

        Storage::disk('public')->put($nomFichier, $pdf->output());

        return $nomFichier;
    }

    public function urlPublique(string $chemin): string
    {
        return asset('storage/' . ltrim($chemin, '/'));
    }
}