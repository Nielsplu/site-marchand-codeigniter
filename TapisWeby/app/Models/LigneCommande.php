<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\LigneCommande;

class LigneCommandeModel extends Model
{
    protected $table            = 'ligne_commande';
    protected $primaryKey       = 'id_ligne';
    protected $returnType       = LigneCommande::class;

    protected $allowedFields    = [
        'id_commande', 
        'id_produit', 
        'quantite', 
        'prix_unitaire'
    ];

    //Verification
    protected $validationRules = [
        'quantite'      => 'required|integer|greater_than[0]',
        'prix_unitaire' => 'required|decimal|greater_than_equal_to[0]',
    ];
}