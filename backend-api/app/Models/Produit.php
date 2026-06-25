<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $fillable = [
        'nom',
        'description',
        'prix',
        'categorie',
        'stock',
        'en_promo',
        'prix_promo',
    ];

    protected $casts = [
        'en_promo' => 'boolean',
        'prix' => 'decimal:2',
        'prix_promo' => 'decimal:2',
    ];

    public function images()
    {
        return $this->hasMany(ProduitImage::class);
    }
}