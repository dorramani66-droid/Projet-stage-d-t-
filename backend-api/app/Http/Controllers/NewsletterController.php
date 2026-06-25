<?php

namespace App\Http\Controllers;

use App\Models\Newsletter;
use App\Models\Produit;
use App\Services\OpenAiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Services\CataloguePdfService;
class NewsletterController extends Controller
{
    protected OpenAiService $openAiService;
    protected CataloguePdfService $pdfService;
    public function __construct(OpenAiService $openAiService, CataloguePdfService $pdfService)
    {
        $this->openAiService = $openAiService;
        $this->pdfService = $pdfService;
    }

    // POST /api/generate-newsletter
    public function generate(Request $request)
{
    $validator = Validator::make($request->all(), [
        'prompt' => 'required|string|min:5|max:500',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    $prompt = $request->input('prompt');

    // Récupère les produits en stock, avec leurs images
    try {
        $produitsEloquent = Produit::with('images')
            ->where('stock', '>', 0)
            ->get();
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Impossible de se connecter à la base de données',
            'message' => $e->getMessage(),
        ], 503);
    }

    if ($produitsEloquent->isEmpty()) {
        return response()->json(['error' => 'Aucun produit disponible en stock'], 404);
    }

    // Prépare un tableau simplifié pour l'IA (id, nom, prix, description...)
    $produitsPourIA = $produitsEloquent->map(function ($produit) {
        return [
            'id' => $produit->id,
            'nom' => $produit->nom,
            'description' => $produit->description,
            'prix' => $produit->prix,
            'categorie' => $produit->categorie,
        ];
    })->toArray();

    try {
        $contenuIA = $this->openAiService->genererContenuPromotionnel($prompt, $produitsPourIA);

        // Associe chaque produit sélectionné par l'IA à ses vraies données (image, prix)
        $produitsPourTemplate = [];
        $produitsIds = [];

        foreach (($contenuIA['produits_selectionnes'] ?? []) as $item) {
            $produitId = $item['id'] ?? null;
            if (!$produitId) continue;

            $produitComplet = $produitsEloquent->firstWhere('id', $produitId);
            if (!$produitComplet) continue;

            $imagePrincipale = $produitComplet->images->firstWhere('est_principale', 1)
                ?? $produitComplet->images->first();

            $imageUrl = $imagePrincipale->url ?? null;

            $imagePath = null;
            if ($imagePrincipale) {
                $filename = basename(parse_url($imagePrincipale->url, PHP_URL_PATH));
                $localPath = public_path('storage/produits/' . $filename);
                // Convertit les backslashes Windows en slashes normaux pour DomPDF
                $localPath = str_replace('\\', '/', $localPath);
                $imagePath = file_exists(str_replace('/', '\\', $localPath)) ? 'file:///' . $localPath : null;
            }

            $produitsPourTemplate[] = [
                'id' => $produitComplet->id,
                'nom' => $produitComplet->nom,
                'prix' => $produitComplet->prix,
                'image_url' => $imageUrl,
                'image_path' => $imagePath,
                'accroche' => $item['accroche'] ?? '',
                'description' => $produitComplet->description,
            ];

            $produitsIds[] = $produitComplet->id;
        }

        // Génère le HTML via le template Blade
        $newsletterHtml = view('newsletters.template', [
            'titre' => $contenuIA['titre_newsletter'] ?? '',
            'sousTitre' => $contenuIA['sous_titre'] ?? '',
            'texteIntro' => $contenuIA['texte_intro'] ?? '',
            'texteConclusion' => $contenuIA['texte_conclusion'] ?? '',
            'produits' => $produitsPourTemplate,
        ])->render();

        // Génère le catalogue PDF avant de persister la newsletter
        $cheminPdf = $this->pdfService->genererCataloguePdf(
            $produitsPourTemplate,
            $contenuIA['titre_newsletter'] ?? 'Catalogue'
        );
        $urlPdf = $this->pdfService->urlPublique($cheminPdf);

        $newsletter = Newsletter::create([
            'prompt_utilisateur' => $prompt,
            'contenu_ia' => $contenuIA,
            'produits_ids' => $produitsIds,
            'newsletter_html' => $newsletterHtml,
            'whatsapp_message' => $contenuIA['texte_whatsapp'] ?? null,
            'catalogue_pdf_path' => $cheminPdf,
            'statut' => 'brouillon',
        ]);

        return response()->json([
            'success' => true,
            'newsletter_id' => $newsletter->id,
            'newsletter_html' => $newsletterHtml,
            'whatsapp_message' => $contenuIA['texte_whatsapp'] ?? '',
            'catalogue_pdf_url' => $urlPdf,
            'produits_inclus' => $produitsPourTemplate,
        ]);

    } catch (\Exception $e) {
        $status = $e->getCode();
        if (!in_array($status, [400, 401, 403, 404, 409, 422, 429, 503], true)) {
            $status = 500;
        }

        return response()->json([
            'error' => 'Erreur lors de la génération',
            'message' => $e->getMessage(),
        ], $status);
    }
}

    private function buildNewsletterHtml(array $contenuIA): string
    {
        $titre = $contenuIA['titre_newsletter'] ?? '';
        $sousTitre = $contenuIA['sous_titre'] ?? '';
        $intro = $contenuIA['texte_intro'] ?? '';
        $conclusion = $contenuIA['texte_conclusion'] ?? '';
        $produits = $contenuIA['produits_selectionnes'] ?? [];

        $html = "<h1>{$titre}</h1>";
        if ($sousTitre) {
            $html .= "<h2>{$sousTitre}</h2>";
        }
        if ($intro) {
            $html .= "<p>{$intro}</p>";
        }
        if (!empty($produits) && is_array($produits)) {
            $html .= '<ul>';
            foreach ($produits as $produit) {
                $id = $produit['id'] ?? '';
                $accroche = $produit['accroche'] ?? '';
                $html .= "<li><strong>Produit {$id}</strong>: {$accroche}</li>";
            }
            $html .= '</ul>';
        }
        if ($conclusion) {
            $html .= "<p>{$conclusion}</p>";
        }

        return $html;
    }
}