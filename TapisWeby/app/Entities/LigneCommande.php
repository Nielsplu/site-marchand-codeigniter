<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class LigneCommande extends Entity
{
    protected $datamap = [];
    protected $dates   = [];
    
    protected $casts   = [
        'id_commande'   => 'integer',
        'id_produit'    => 'integer',
        'quantite'      => 'integer',
        'prix_unitaire' => 'float',
    ];

    //Total 
    public function getTotal(): float
    {
        return $this->attributes['prix_unitaire'] * $this->attributes['quantite'];
    }

    public function getTotalFormate(): string
    {
        return number_format($this->getSousTotal(), 2, ',', ' ') . ' €';
    }
}