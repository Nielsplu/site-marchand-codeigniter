<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\Produit;

class ProduitModel extends Model
{
    protected $table            = 'produit';
    protected $primaryKey       = 'id_produit';
    
    protected $returnType       = Produit::class;

    protected $allowedFields    = [
        'id_vendeur', 
        'id_categorie', 
        'titre', 
        'description_courte', 
        'description_longue', 
        'prix', 
        'stock_disponible', 
        'dimensions', 
        'matiere', 
        'statut_produit', 
        'date_creation', 
        'motif_refus'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'date_creation';
    protected $updatedField  = null;

    //Verification
    protected $validationRules = [
        'titre'            => 'required|min_length[3]|max_length[150]',
        'prix'             => 'required|decimal|greater_than[0]',
        'stock_disponible' => 'required|integer|greater_than_equal_to[0]',
        'id_categorie'     => 'required|integer',
    ];
}