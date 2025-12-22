<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\Adresse;

class AdresseModel extends Model
{
    protected $table            = 'adresse';
    protected $primaryKey       = 'id_adresse';
    protected $returnType       = Adresse::class;

    protected $allowedFields    = [
        'id_utilisateur', 
        'titre',            
        'nom_destinataire', 
        'rue', 
        'complement', 
        'code_postal', 
        'ville', 
        'telephone',
        'id_pays'
    ];

    protected $validationRules = [
        'titre'       => 'required|min_length[2]',
        'rue'         => 'required|min_length[5]',
        'code_postal' => 'required|min_length[4]', 
        'ville'       => 'required|min_length[2]',
        'telephone'   => 'required|min_length[10]',
    ];
}