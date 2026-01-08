<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\User;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';

    protected $useAutoIncrement = true;
    protected $returnType       = User::class; 
    protected $useSoftDeletes   = false;  
    protected $protectFields    = true;
    protected $allowedFields = [
        'email',
        'password', 
        'lastname', 'firstname',
        'created_at', 
        'role' 
    ];

    protected $useTimestamps = true;       
    protected $createdField  = 'created_at'; 
    protected $updatedField  = '';        

    protected $validationRules = [
        'email'        => 'required|valid_email|is_unique[users.email,id,{id}]',
        'lastname'     => 'required|min_length[2]',
        'firstname'    => 'required|min_length[2]',
        'password'     => 'required|min_length[8]', 
        'role'         => 'in_list[ADMIN,SELLER,CUSTOMER]'
    ];
    
    protected $validationMessages = [
        'email' => [
            'is_unique' => 'This email is already used.'
        ]
    ];


    // Check connection information
    public function checkConnection(string $email, string $password)
    {
        $user = $this->where('email', $email)->first();
        
        if (!$user) return false;

        // 1. Vérification normale (Hash)
        if (password_verify($password, $user->password)) {
            return $user;
        }

        // 2. Fallback: Vérification mot de passe en clair (pour les données de Seed/Test mal hashées)
        if ($password === $user->password) {
            // On met à jour le mot de passe pour qu'il soit hashé la prochaine fois
            $user->password = $password; 
            $this->save($user);
            return $user;
        }

        return false;
    }

    // Get a user by email (e.g. for forgot password)
    public function getByEmail(string $email)
    {
        return $this->where('email', $email)->first();
    }

    // Get users by role
    public function getUsersByRole(string $role, int $perPage = 20)
    {
        return $this->where('role', $role)
                    ->orderBy('created_at', 'DESC')
                    ->paginate($perPage);
    }

    // Get all users paginated
    public function getAllUsersPaginated(int $perPage = 10, ?string $role = null)
    {
        $builder = $this->orderBy('created_at', 'DESC');

        if ($role && in_array($role, ['SELLER', 'CUSTOMER'])) {
            $builder->where('role', $role);
        }

        return $builder->paginate($perPage, 'users');
    }

    // Count total users
    public function countAllUsers()
    {
        return $this->countAllResults();
    }

    // Get latest registered users
    public function getLatestRegistered(int $limit = 5)
    {
        return $this->orderBy('created_at', 'DESC')
                    ->findAll($limit);
    }
}