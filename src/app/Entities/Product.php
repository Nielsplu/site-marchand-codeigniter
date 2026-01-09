<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;
use App\Traits\PriceTrait; 
use App\Traits\ImageTrait;
use App\Traits\RatingTrait;

class Product extends Entity
{
    use PriceTrait;
    use ImageTrait;
    use RatingTrait;

    protected $dates = [
        'created_at', 
        'updated_at',
        'deleted_at'
    ];

    protected $casts = [
        'id'               => 'integer',
        'price'            => 'float',
        'stock_available'  => 'integer',
        'seller_id'        => 'integer',
        'category_id'      => 'integer',
        'average_rating'   => 'float',
    ];

    // verifie si le produit est disponible
    public function isAvailable(): bool
    {
        return (
            $this->product_status === STATUS_APPROVED && 
            $this->stock_available > 0
        );
    }

    public function isPurchasable(): bool
    {
        return $this->isAvailable();
    }

    // avertit les vendeurs si le stock est bas
    public function needsStock(): bool
    {
        return $this->stock_available <= 3;
    }

    // pour l'affichage du prix
    public function getFormattedPrice(): string
    {
        return $this->formatPrice($this->attributes['price']);
    }

    // retourne le lien du produit
    public function getLink(): string
    {
        if (!empty($this->attributes['alias'])) {
            return base_url('product/' . $this->attributes['alias']);
        }
        return base_url('product/' . $this->attributes['id']);
    }

    // calcule la note moyenne pour l'affichage
    public function getAverageRating(): float
    {
        return round($this->attributes['average_rating'] ?? 0, 1);
    }

    public function getStars(): string
    {
        return $this->generateRatingHtml($this->attributes['average_rating'] ?? 0);
    }
}