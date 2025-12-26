<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\Categorie;

class CategorieModel extends Model
{
    protected $table            = 'categorie';
    protected $primaryKey       = 'id_categorie';
    
    protected $returnType       = Categorie::class;
    
    protected $allowedFields = ['nom', 'description', 'image_url', 'alias'];

    //Vérification
    protected $validationRules  = [
        'nom' => 'required|min_length[3]|is_unique[categorie.nom]',
    ];
}