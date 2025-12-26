<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\Client;

class ClientModel extends Model
{
    protected $table            = 'client';
    protected $primaryKey       = 'id_utilisateur';
    protected $returnType       = Client::class;
    
    protected $useAutoIncrement = false; 

    protected $allowedFields    = ['id_utilisateur', 'telephone', 'date_naissance'];
}