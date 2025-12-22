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
        'date_commande', 
        'total', 
        'statut',  
        'adresse_archivee'
    ];

    //Verification
    protected $validationRules = [
        'total'  => 'required|decimal|greater_than[0]',
        'statut' => 'in_list[EN_ATTENTE,PAYE,EXPEDIE,LIVRE,ANNULE]',
    ];
}