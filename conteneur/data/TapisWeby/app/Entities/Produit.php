<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class Produit extends Entity
{
    protected $dates = ['date_creation'];

    //converstion automatique 
    protected $casts = [
        'prix'             => 'float',
        'stock_disponible' => 'integer',
        'id_vendeur'       => 'integer',
        'id_categorie'     => 'integer',
    ];

    //On verifie si un produit est disponible
    public function estDisponible(): bool
    {
        return (
            $this->attributes['statut_produit'] === 'APPROUVE' && 
            $this->attributes['stock_disponible'] > 0
        );
    }

    //Pour l'affiche du prix 
    public function getPrixFormate(): string
    {
        return number_format($this->attributes['prix'], 2, ',', ' ') . ' €';
    }
}