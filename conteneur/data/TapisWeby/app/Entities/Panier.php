<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;
use CodeIgniter\I18n\Time;

class Panier extends Entity
{
    protected $dates = ['date_creation', 'date_modification'];
    
    protected $casts = [
        'id_client' => 'integer',
        'total'     => 'float', 
    ];

    //regarde si panier abandonne est donc sup pour la bd
    public function estAbandonne(): bool
    {
        $hier = Time::now()->subHours(24);
        return $this->date_modification < $hier;
    }
}