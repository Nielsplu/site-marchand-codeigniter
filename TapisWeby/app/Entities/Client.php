<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class Client extends Entity
{
    protected $casts = [
        'id_utilisateur'   => 'integer',
    ];

    //Formate l'affichage
    public function getTelephoneAffiche(): string
    {
        $tel = $this->attributes['telephone'] ?? '';
        return implode(' ', str_split($tel, 2));
    }
}