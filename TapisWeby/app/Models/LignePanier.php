<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\LignePanier;

class LignePanierModel extends Model
{
    protected $table            = 'ligne_panier';
    protected $primaryKey       = 'id_ligne_panier';
    protected $returnType       = LignePanier::class;

    protected $allowedFields    = ['id_panier', 'id_produit', 'quantite'];

    protected $validationRules  = [
        'quantite' => 'required|integer|greater_than[0]',
    ];
}