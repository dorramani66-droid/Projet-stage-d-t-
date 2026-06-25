<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Newsletter extends Model
{
    protected $fillable = [
        'prompt_utilisateur',
        'contenu_ia',
        'produits_ids',
        'newsletter_html',
        'whatsapp_message',
        'catalogue_pdf_path',
        'statut',
    ];

    protected $casts = [
        'contenu_ia' => 'array',
        'produits_ids' => 'array',
    ];
}