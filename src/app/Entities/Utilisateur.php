<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;
use App\Traits\DateTrait;  
use App\Traits\ImageTrait;

class Utilisateur extends Entity
{
    use DateTrait;
    use ImageTrait;

    protected $dates = [
        'date_inscription',
        'deleted_at'
    ];
    
    
    public function setDateInscription(string $date)
    {
        $this->attributes['date_inscription'] = ($date === '-' || empty($date)) ? null : $date;

        return $this;
    }
    //Cette fonction crypte mdp
    public function setMotDePasse(string $motDePasse)
    {   
        //On crypte le mdp avant de le mettre dans la base de données
        $this->attributes['mot_de_passe'] = password_hash($motDePasse, PASSWORD_DEFAULT);
        return $this;
    }

    public function getIdentite(): string
    {
        return ucfirst($this->attributes['prenom']) . ' ' . strtoupper($this->attributes['nom']);
    }

    public function estAdmin(): bool
    {
        return isset($this->attributes['role']) && $this->attributes['role'] === 'ADMIN';
    }

    public function estVendeur(): bool
    {
        return isset($this->attributes['role']) && $this->attributes['role'] === 'VENDEUR';
    }

    public function getDateInscriptionFormatee()
    {
        return $this->formaterDate($this->attributes['date_inscription'] ?? null, false); 
    }
    
}