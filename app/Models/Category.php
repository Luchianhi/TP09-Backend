<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    // LAB8 : ['name'] — LAB9 étape 5 : ajout de 'description'
    protected $fillable = ['name', 'description'];

    /**
     * Une catégorie contient plusieurs produits (HasMany).
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
