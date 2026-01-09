<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\Seller;

class SellerModel extends Model
{
    protected $table            = 'sellers';
    protected $primaryKey       = 'user_id';
    protected $returnType       = Seller::class;

    protected $useAutoIncrement = false; 

    protected $useSoftDeletes   = true; 
    protected $deletedField     = 'deleted_at';
    
    protected $allowedFields    = [
        'user_id', 
        'shop_name', 
        'shop_description', 
        'siret', 
        'status', 
        'refusal_reason',
        'deleted_at'
    ];

    protected $validationRules = [
        'shop_name' => 'required|min_length[3]',
        'siret'     => 'required|exact_length[14]|is_unique[sellers.siret,user_id,{user_id}]',
        'status'    => 'in_list['.SELLER_PENDING.','.SELLER_VALIDATED.','.SELLER_REFUSED.','.SELLER_SUSPENDED.']',
    ];

    protected $validationMessages = [
        'siret' => [
            'is_unique' => 'This SIRET number is already registered on the platform.'
        ]
    ];

    protected $beforeUpdate = ['checkStatusReset'];


    // Retrieves the complete profile of a seller with user info
    public function getFullProfile(int $userId)
    {
        return $this->select('sellers.*, users.email, users.lastname, users.firstname, users.created_at')
                    ->join('users', 'users.id = sellers.user_id')
                    ->find($userId);
    }

    public function countSellersPendingValidation()
    {
        return $this->where('status', SELLER_PENDING)->countAllResults();
    }

    // Retrieves pending sellers
    public function getSellersPendingValidation(int $perPage = 20)
    {
        return $this->select('sellers.user_id, sellers.shop_name, sellers.shop_description, sellers.siret, sellers.status, users.created_at as registration_date, users.email')
                    ->join('users', 'users.id = sellers.user_id') 
                    ->where('status', SELLER_PENDING)
                    ->orderBy('users.created_at', 'ASC')
                    ->paginate($perPage, 'vendors');
    }

    // Validate seller
    public function validateSeller(int $sellerId)
    {
        return $this->update($sellerId, [
            'status' => SELLER_VALIDATED,
            'refusal_reason' => null
        ]);
    }

    // Refuse a seller with a reason
    public function rejectSeller(int $sellerId, string $reason)
    {
        return $this->update($sellerId, [
            'status' => SELLER_REFUSED,
            'refusal_reason' => $reason
        ]);
    }

    protected function checkStatusReset(array $data)
    {
        if (!isset($data['id'])) return $data;

        $ids = (array)$data['id'];
        $id = reset($ids);

        $old = $this->find((int)$id);
        if (!$old) return $data;

        // Champs a verifier pour changement
        $sensitive = ['shop_name', 'shop_description', 'siret'];
        $changed = false;

        foreach ($data['data'] as $key => $value) {
            if (!in_array($key, $sensitive)) continue;
            $oldVal = trim((string)$old->$key);
            $newVal = trim((string)$value);
            $oldVal = str_replace("\r\n", "\n", $oldVal);
            $newVal = str_replace("\r\n", "\n", $newVal);
            if ($oldVal !== $newVal) { $changed = true; break; }
        }

        if ($changed && $old->status !== SELLER_PENDING) {
            $data['data']['status'] = SELLER_PENDING;
            $data['data']['refusal_reason'] = null;
        }

        return $data;
    }
}