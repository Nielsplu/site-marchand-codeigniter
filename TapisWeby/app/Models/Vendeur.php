<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\Vendeur;

class VendeurModel extends Model
{
    protected $table            = 'vendeur';
    protected $primaryKey       = 'id_vendeur';
    
    protected $returnType       = Vendeur::class;
    
    protected $allowedFields    = [
        'id_utilisateur', 
        'nom_boutique', 
        'description_boutique', 
        'siret', 
        'statut', 
        'motif_refus'
    ];

    //Verification
    protected $validationRules = [
        'nom_boutique' => 'required|min_length[3]',
        'siret'        => 'required|exact_length[14]',
        'statut'       => 'in_list[EN_ATTENTE_VALIDATION,VALIDE,REFUSE,SUSPENDU]',
    ];
}