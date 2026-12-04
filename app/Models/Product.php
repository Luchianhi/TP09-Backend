<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    // LAB8 : 'quantity' — LAB9 étape 6 : colonne renommée 'stock'
    protected $fillable = ['name', 'price', 'stock', 'description', 'category_id'];

    // LAB8 (Laravel 13) : méthode casts() — Laravel 10 utilise la propriété $casts
    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
    ];

    /**
     * Chaque produit appartient à une catégorie (BelongsTo).
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // LAB9 étape 17 – Scope de recherche
    public function scopeSearch($query, $term)
    {
        return $query->where('name', 'LIKE', "%{$term}%")
                     ->orWhere('description', 'LIKE', "%{$term}%");
    }
}
