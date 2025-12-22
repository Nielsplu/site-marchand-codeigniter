<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\Avis;

class AvisModel extends Model
{
    protected $table            = 'avis';
    protected $primaryKey       = 'id_avis';
    protected $returnType       = Avis::class;

    protected $allowedFields    = [
        'id_produit', 
        'id_client', 
        'note', 
        'commentaire', 
        'date_publication'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'date_publication';
    protected $updatedField  = null;

    protected $validationRules = [
        'note'        => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
        'commentaire' => 'required|min_length[10]|max_length[500]',
    ];
}