<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class LignePanier extends Entity
{
    protected $casts = [
        'id_panier'  => 'integer',
        'id_produit' => 'integer',
        'quantite'   => 'integer',
    ];
    
}