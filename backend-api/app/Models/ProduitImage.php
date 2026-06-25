<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProduitImage extends Model
{
    protected $fillable = [
        'produit_id',
        'url',
        'est_principale',
    ];

    protected $casts = [
        'est_principale' => 'boolean',
    ];

    public function getUrlAttribute($value): ?string
    {
        if (empty($value)) {
            return $value;
        }

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }

        $value = ltrim($value, '/');

        if (str_starts_with($value, 'storage/')) {
            return asset($value);
        }

        return asset('storage/' . $value);
    }

    public function setUrlAttribute($value): void
    {
        if (empty($value)) {
            $this->attributes['url'] = $value;
            return;
        }

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            $this->attributes['url'] = $value;
            return;
        }

        $value = ltrim($value, '/');
        if (str_starts_with($value, 'storage/')) {
            $this->attributes['url'] = asset($value);
            return;
        }

        $this->attributes['url'] = asset('storage/' . $value);
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }
}