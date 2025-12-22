<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class Vendeur extends Entity
{
    //converstion automatique 
    protected $casts   = [
        'id_utilisateur' => 'integer',
    ];

    // Verifie si le vendeur peut faire des actions 
    public function estActif(): bool
    {
        return $this->attributes['statut'] === 'VALIDE';
    }

    // Verifie si le vendeur attend validation de l'admin
    public function estEnAttente(): bool
    {
        return $this->attributes['statut'] === 'EN_ATTENTE_VALIDATION';
    }
}