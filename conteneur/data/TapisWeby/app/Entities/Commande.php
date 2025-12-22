<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class Commande extends Entity
{
    protected $dates = ['date_commande'];

    // Conversion
    protected $casts = [
        'total'     => 'float',
        'id_client' => 'integer',
    ];

    //Format des prix
    public function getTotalFormate(): string
    {
        return number_format($this->attributes['total'], 2, ',', ' ') . ' €';
    }

    //Regarde si le commande est termine pour la mettre dans l'hostorique
    public function estTerminee(): bool
    {
        return in_array($this->attributes['statut'], ['LIVRE', 'ANNULE']);
    }

    //fonction our faire jolie 
    public function getCouleurStatut(): string
    {
        return match ($this->attributes['statut']) {
            'EN_ATTENTE' => 'bg-warning', 
            'PAYE'       => 'bg-info',    
            'EXPEDIE'    => 'bg-primary', 
            'LIVRE'      => 'bg-success', 
            'ANNULE'     => 'bg-danger',  
            default      => 'bg-secondary',
        };
    }
}