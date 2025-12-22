<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class Avis extends Entity
{
    protected $dates = ['date_publication'];
    
    protected $casts = [
        'note'       => 'integer',
        'id_produit' => 'integer',
        'id_client'  => 'integer'
    ];

    
    public function getEtoiles()
    {
        // a faire
       return ;
    }
}