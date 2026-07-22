<?php

namespace App\Http\Controllers;

use App\Mail\NewsletterMail;
use App\Models\Newsletter;
use App\Models\ClientPotentielle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class EnvoiNewsletterController extends Controller
{
    // POST /api/envoyer-newsletter
    public function envoyer(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'newsletter_id' => 'required|exists:newsletters,id',
            'client_ids' => 'required|array|min:1',
            'client_ids.*' => 'exists:client_potentielles,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $newsletter = Newsletter::findOrFail($request->newsletter_id);
        $clients = ClientPotentielle::whereIn('id', $request->client_ids)->get();

        $envoyes = 0;
        $echecs = [];

        foreach ($clients as $client) {
            try {
                Mail::to($client->email)
                    ->send(new NewsletterMail(
                        $newsletter->newsletter_html,
                        $newsletter->contenu_ia['titre_newsletter'] ?? 'Newsletter'
                    ));
                $envoyes++;
            } catch (\Exception $e) {
                $echecs[] = [
                    'client' => $client->Nom,
                    'email' => $client->{'E-mail'},
                    'erreur' => $e->getMessage(),
                ];
            }
        }

        // Met à jour le statut de la newsletter
        $newsletter->update([
            'statut' => $envoyes > 0 ? 'envoye' : 'echec',
            'nb_clients_cibles' => count($request->client_ids),
            'envoye_le' => now(),
        ]);

        return response()->json([
            'success' => true,
            'envoyes' => $envoyes,
            'echecs' => $echecs,
            'total_clients' => count($request->client_ids),
        ]);
    }
}