<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\Administrateur;

class AdministrateurModel extends Model
{
    protected $table            = 'administrateur';
    protected $primaryKey       = 'id_admin';
    protected $returnType       = Administrateur::class;

    protected $allowedFields    = ['id_utilisateur'];

    protected $validationRules  = [
        'id_utilisateur' => 'required|integer|is_unique[administrateur.id_utilisateur]',
    ];
    
    protected $validationMessages = [
        'id_utilisateur' => [
            'is_unique' => 'Cet utilisateur est déjà un administrateur.'
        ]
    ];
}