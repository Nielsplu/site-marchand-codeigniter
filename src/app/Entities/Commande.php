<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;
use App\Traits\DateTrait;
use App\Traits\PrixTrait;

class Commande extends Entity
{
    use DateTrait;
    use PrixTrait;

    protected $dates = ['date_commande'];

    protected $casts = [
        'id_commande' => 'integer',
        'id_client'   => 'integer',
        'total_ttc'   => 'float',
        'frais_port'  => 'float',
    ];

    // Utilise un nom cohérent avec Produit
    public function getPrixFormate(): string
    {
        return $this->formaterPrix($this->total_ttc);
    }

    // Vérifie si la commande est terminée
    public function estTerminee(): bool
    {
        return in_array($this->statut, ['LIVREE', 'ANNULEE']);
    }

    // Formate la date de commande
    public function getDateFormatee(): string
    {
        return $this->formaterDate($this->date_commande);
    }

    public function getAdresseLivraisonComplete(): string
    {
        return $this->adresse_liv_rue . ', ' . 
               $this->adresse_liv_cp . ' ' . 
               $this->adresse_liv_ville . ' (' . 
               strtoupper($this->adresse_liv_pays) . ')';
    }
}