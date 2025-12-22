<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class Adresse extends Entity
{
    protected $datamap = [];
    protected $dates   = [];
    protected $casts   = [
        'id_utilisateur' => 'integer',
        'id_pays'        => 'integer',
    ];

    ///renvoie l'adresse
    public function getAdresseComplete(): string
    {
        // Exemple : "10 rue de la Paix, 75000 Paris"
        return $this->attributes['rue'] . ', ' . 
               $this->attributes['code_postal'] . ' ' . 
               $this->attributes['ville'];
    }

    //Affiche nom destinataire si different de toi meme
    public function getNomDestinataire(): string
    {
        if (!empty($this->attributes['nom_destinataire'])) {
            return $this->attributes['nom_destinataire'];
        }
        return 'Moi-même';
    }
}