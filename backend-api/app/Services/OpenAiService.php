<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class OpenAiService
{
    protected ?string $apiKey;
    protected string $apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent';

    public function __construct()
    {
        $this->apiKey = config('services.gemini.key');
    }

    public function genererContenuPromotionnel(string $prompt, array $produits): array
    {
        if (empty($this->apiKey)) {
            throw new \Exception('Clé Gemini manquante. Veuillez définir GEMINI_API_KEY dans le fichier .env.');
        }

        $systemPrompt = $this->buildSystemPrompt();
        $userPrompt = $this->buildUserPrompt($prompt, $produits);

        $lastResponseBody = null;
        $lastStatus = null;
        $lastErrorMessage = null;
        $apiUrl = $this->apiUrl;

        try {
            $response = Http::withHeaders([
                    'x-goog-api-key' => $this->apiKey,
                    'Content-Type' => 'application/json',
                ])
                ->timeout(10)
                ->withOptions([
                    'connect_timeout' => 5,
                    'read_timeout' => 10,
                ])
                ->post($apiUrl, [
                    'contents' => [
                        [
                            'role' => 'user',
                            'parts' => [
                                ['text' => $systemPrompt . "\n\n" . $userPrompt],
                            ],
                        ],
                    ],
                    'generationConfig' => [
                        'temperature' => 0.7,
                        'responseMimeType' => 'application/json',
                    ],
                ]);

            $lastResponseBody = $response->body();
            $lastStatus = $response->status();

            if ($response->successful()) {
                $content = $response->json('candidates.0.content.parts.0.text');
                if ($content) {
                    $data = $this->decodeJsonResponse($content);
                    if (is_array($data)) {
                        return $data;
                    }
                    $lastErrorMessage = 'Réponse IA invalide (JSON malformé).';
                    $lastStatus = 500;
                } else {
                    $lastErrorMessage = 'Réponse Gemini vide ou inattendue.';
                    $lastStatus = 500;
                }
            } else {
                $lastErrorMessage = $this->buildGeminiErrorMessage($response->json(), $lastResponseBody);
            }
        } catch (\Throwable $e) {
            $message = 'Erreur Gemini : ' . $e->getMessage();
            if (method_exists($e, 'getCode') && $e->getCode() >= 400) {
                $status = $e->getCode();
            } else {
                $status = 503;
            }
            throw new \Exception($message, $status);
        }

        if ($lastStatus === 429) {
            throw new \Exception('Quota Gemini dépassé: ' . $lastErrorMessage, 429);
        }

        if ($lastStatus === 503) {
            throw new \Exception('Gemini indisponible pour le moment: ' . $lastErrorMessage, 503);
        }

        throw new \Exception('Erreur Gemini: ' . ($lastErrorMessage ?? $lastResponseBody ?? 'Aucune réponse'), $lastStatus ?? 500);
    }

    private function decodeJsonResponse(string $content, int $depth = 0): mixed
    {
        if ($depth > 6) {
            return null;
        }

        $decoded = json_decode($content, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            if (is_string($decoded)) {
                return $this->decodeJsonResponse($decoded, $depth + 1);
            }
            return $decoded;
        }

        $normalized = trim($content);

        if ($this->isQuotedJsonString($normalized)) {
            $inner = substr($normalized, 1, -1);
            return $this->decodeJsonResponse($inner, $depth + 1);
        }

        $candidates = [
            stripslashes($normalized),
            trim($normalized, '"'),
            stripslashes(trim($normalized, '"')),
        ];

        foreach ($candidates as $candidate) {
            if ($candidate === $normalized) {
                continue;
            }

            $decoded = json_decode($candidate, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                if (is_string($decoded)) {
                    return $this->decodeJsonResponse($decoded, $depth + 1);
                }
                return $decoded;
            }

            $extracted = $this->extractJsonFromString($candidate);
            if ($extracted !== null) {
                $decoded = json_decode($extracted, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    return $decoded;
                }
            }
        }

        return null;
    }

    private function isQuotedJsonString(string $text): bool
    {
        return str_starts_with($text, '"') && str_ends_with($text, '"');
    }

    /**
     * Extrait le premier objet JSON trouvé dans une chaîne de texte.
     * Retourne la sous-chaîne JSON ou null si aucun objet valide trouvé.
     */
    private function extractJsonFromString(string $text): ?string
    {
        $start = strpos($text, '{');
        if ($start === false) {
            return null;
        }

        $len = strlen($text);
        $depth = 0;
        $inString = false;
        $escape = false;

        for ($i = $start; $i < $len; $i++) {
            $char = $text[$i];

            if ($escape) {
                $escape = false;
                continue;
            }

            if ($char === '\\') {
                $escape = true;
                continue;
            }

            if ($char === '"') {
                $inString = !$inString;
                continue;
            }

            if ($inString) {
                continue;
            }

            if ($char === '{') {
                $depth++;
            } elseif ($char === '}') {
                $depth--;
                if ($depth === 0) {
                    $json = substr($text, $start, $i - $start + 1);
                    return $json;
                }
            }
        }

        return null;
    }

    private function buildGeminiErrorMessage(array|null $errorBody, string $rawBody): string
    {
        if (is_array($errorBody) && isset($errorBody['error']['message'])) {
            $message = $errorBody['error']['message'];

            if (!empty($errorBody['error']['details']) && is_array($errorBody['error']['details'])) {
                foreach ($errorBody['error']['details'] as $detail) {
                    if (isset($detail['@type']) && str_ends_with($detail['@type'], 'RetryInfo') && isset($detail['retryDelay'])) {
                        $message .= ' Réessayez dans ' . $detail['retryDelay'] . '.';
                        break;
                    }
                }
            }

            return $message;
        }

        return $rawBody ?: 'Erreur inconnue de Gemini.';
    }

    private function buildSystemPrompt(): string
    {
        return <<<PROMPT
Tu es un expert en marketing digital pour une boutique en ligne.
Tu reçois un prompt utilisateur et une liste de produits disponibles en stock.

Ta mission :
1. Rédiger un texte promotionnel complet pour une newsletter email.
2. Rédiger une version courte (max 300 caractères) pour WhatsApp, avec émojis.
3. Sélectionner et classer les produits les plus pertinents (maximum 6), du plus pertinent au moins pertinent.
4. Pour chaque produit sélectionné, rédiger une courte accroche marketing (1 phrase, max 15 mots).

Réponds UNIQUEMENT avec un objet JSON valide, sans texte avant ou après, respectant exactement cette structure :

{
  "titre_newsletter": "string",
  "sous_titre": "string",
  "texte_intro": "string",
  "texte_whatsapp": "string",
  "produits_selectionnes": [
    { "id": "number", "accroche": "string" }
  ],
  "texte_conclusion": "string"
}
PROMPT;
    }

    private function buildUserPrompt(string $prompt, array $produits): string
    {
        $produitsJson = json_encode($produits, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        return <<<PROMPT
Prompt de l'utilisateur : "{$prompt}"

Liste des produits disponibles (JSON) :
{$produitsJson}

Génère le contenu en respectant strictement le format JSON demandé.
PROMPT;
    }
}