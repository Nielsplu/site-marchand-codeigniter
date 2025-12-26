<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\Utilisateur;

class UtilisateurModel extends Model
{
    protected $table            = 'utilisateur';
    protected $primaryKey       = 'id_utilisateur';

    protected $useAutoIncrement = true;
    protected $returnType       = Utilisateur::class; 
    protected $useSoftDeletes   = false;  
    protected $protectFields    = true;
    protected $allowedFields = [
        'email',
        'mot_de_passe', 
        'nom', 'prenom',
        'date_inscription', 
        'role' 
    ];

    protected $useTimestamps = true;       
    protected $createdField  = 'date_inscription'; 
    protected $updatedField  = null;        

    //Verification
    protected $validationRules      = [
        'email' => 'required|valid_email|is_unique[utilisateur.email]',
        'nom'   => 'required|min_length[2]',
    ];

    
    // Vérifie les informations de connexion d'un utilisateur
    public function verifierConnexion(string $email, string $motDePasse)
    {
        $user = $this->where('email', $email)->first();

        if ($user && password_verify($motDePasse, $user->getMotDePasse())) {
            return $user;
        }
        return false;
    }
}