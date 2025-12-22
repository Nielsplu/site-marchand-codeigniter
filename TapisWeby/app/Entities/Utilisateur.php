<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class Utilisateur extends Entity
{
    protected $dates   = ['date_inscription'];

    //Cette fonction crypte mdp
    public function setMotDePasse(string $motDePasse)
    {   
        //On crypte le mdp avant de le mettre dans la base de données
        $this->attributes['mot_de_passe'] = password_hash($motDePasse, PASSWORD_DEFAULT);
        return $this;
    }
}