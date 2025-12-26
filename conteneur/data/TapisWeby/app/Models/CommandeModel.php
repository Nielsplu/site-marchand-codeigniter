<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\Commande;

class CommandeModel extends Model
{
    protected $table            = 'commande';
    protected $primaryKey       = 'id_commande';
    protected $returnType       = Commande::class;

    protected $allowedFields    = [
        'id_client',
        'reference',       
        'date_commande',
        'statut',
        'mode_livraison',  
        'adresse_liv_rue',  
        'adresse_liv_cp',   
        'adresse_liv_ville',
        'adresse_liv_pays', 
        'total_ttc',        
        'frais_port'        
    ];

    //Verification
    protected $validationRules = [
        'total_ttc' => 'required|decimal|greater_than[0]',
        'statut'    => 'in_list[EN_COURS_VALIDATION,PAYEE,EN_PREPARATION,EXPEDIEE,LIVREE,ANNULEE]',
    ];

    // renvoie l'historique des commandes d'un client dans l'ordre décroissant
    public function getHistoriqueClient(int $idClient)
    {
        return $this->where('id_client', $idClient)
                    ->orderBy('date_commande', 'DESC')
                    ->findAll();
    }

    
}