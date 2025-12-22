<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\Panier;

class PanierModel extends Model
{
    protected $table            = 'panier';
    protected $primaryKey       = 'id_panier';
    protected $returnType       = Panier::class;

    protected $allowedFields    = ['id_client', 'date_creation', 'date_modification'];

    
    protected $useTimestamps = true;
    protected $createdField  = 'date_creation';
    protected $updatedField  = 'date_modification';
}