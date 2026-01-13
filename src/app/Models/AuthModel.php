<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\User;

class AuthModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $returnType       = User::class;
    protected $allowedFields    = ['lastname', 'firstname', 'email', 'password', 'role', 'created_at'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = '';

    // Utilisation des mêmes règles de validation que UserModel si nécessaire, ou plus spécifiques à l'inscription
    protected $validationRules = [
        'email'        => 'required|valid_email|is_unique[users.email]',
        'lastname'     => 'required|min_length[2]',
        'firstname'    => 'required|min_length[2]',
        'password'     => 'required|min_length[8]',
        'role'         => 'in_list[ADMIN,SELLER,CUSTOMER]'
    ];

    /**
     * Vérifie les informations de connexion
     */
    public function checkConnection(string $email, string $password)
    {
        $user = $this->where('email', $email)->first();

        if ($user && password_verify($password, $user->password)) {
            return $user;
        }

        return false;
    }

    /**
     * Enregistre un nouvel utilisateur
     */
    public function registerUser(array $userData, ?array $sellerData = null)
    {
        $this->db->transStart();

        $userId = $this->insert($userData, true);

        if (!$userId) {
            $this->db->transRollback();
            return false;
        }

        if ($sellerData && $userData['role'] === 'SELLER') {
            $sellerModel = new \App\Models\SellerModel();
            $sellerData['user_id'] = $userId;
            $sellerData['status'] = 'PENDING_VALIDATION'; 
            
            if (!$sellerModel->insert($sellerData)) {
                // On récupère les erreurs du modèle vendeur pour les afficher
                $this->validationRules = array_merge($this->validationRules, $sellerModel->getValidationRules());
                // Hacky way to expose errors, but effective
                // Better approach: return an error object or exceptions. 
                // For now, let's just make sure the transaction fails.
                $this->db->transRollback();
                return false; 
            }
        } elseif ($userData['role'] === 'CUSTOMER') {
            $customerModel = new \App\Models\CustomerModel();
            $customerData = ['user_id' => $userId];
            
            if (!$customerModel->insert($customerData)) {
                 $this->validationRules = array_merge($this->validationRules, $customerModel->getValidationRules());
                 $this->db->transRollback();
                 return false;
            }
        }

        $this->db->transComplete();

        return $this->db->transStatus();
    }
}
