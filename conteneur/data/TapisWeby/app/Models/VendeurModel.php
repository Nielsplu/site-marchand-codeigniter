<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\Vendeur;

class VendeurModel extends Model
{
    protected $table            = 'vendeur';
    protected $primaryKey       = 'id_utilisateur';
    protected $returnType       = Vendeur::class;

    protected $useAutoIncrement = false;
    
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

    // Récupère les vendeurs en attente de validation pour l'admin
    public function getVendeursEnAttente()
    {
        return $this->select('id_utilisateur, nom_boutique, siret, date_creation, statut')
                    ->where('statut', 'EN_ATTENTE_VALIDATION')
                    ->findAll();
    }
}