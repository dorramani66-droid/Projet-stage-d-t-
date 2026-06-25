<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientPotentielle extends Model
{
    use HasFactory;

    // Évite les erreurs de pluriels automatiques en spécifiant le nom exact de la table SQL
    protected $table = 'client_potentielles';

    // Liste des champs autorisés à être ajoutés ou modifiés depuis l'application Flutter
    protected $fillable = [
        'nom',
        'email',
        'status',
        'secteur',
        'interet_potentielle',
        'source',
        'estimations_valeur',
        'probabilite_reussi',
        'notes',
    ];
}