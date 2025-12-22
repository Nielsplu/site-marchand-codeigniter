<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class PhotoProduit extends Entity
{
    protected $casts = [
        'id_produit' => 'integer',
    ];

    //return l'endroit ou est l'image
    public function getSrc(): string
    {
        return base_url('uploads/produits/' . $this->attributes['nom_fichier']);
    }
}