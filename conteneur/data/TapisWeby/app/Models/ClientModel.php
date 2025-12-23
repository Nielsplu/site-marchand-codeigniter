<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\Client;

class ClientModel extends Model
{
    protected $table            = 'client';
    protected $primaryKey       = 'id_client';
    protected $returnType       = Client::class;

    protected $allowedFields    = ['id_utilisateur', 'telephone'];

    protected $validationRules  = [
        // Il faudra verife le format 
    ];
}