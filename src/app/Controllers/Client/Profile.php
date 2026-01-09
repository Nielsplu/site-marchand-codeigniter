<?php

namespace App\Controllers\Client;

use App\Controllers\BaseController;

class Profile extends ClientBaseController
{
    public function index()
    {
        $userId = $this->getUserId();
        
        $data = array_merge($this->clientData, [
            'addresses' => $this->addressModel->where('user_id', $userId)->findAll()
        ]);

        return view('client/profile/index', $data);
    }

    public function update()
    {
        $userId   = $this->getUserId();
        
        // Fetch User and Customer separately for saving
        $user     = $this->userModel->find($userId);
        $customer = $this->customerModel->find($userId);

        if (!$user) {
            return redirect()->back()->with('error', 'Utilisateur introuvable.');
        }

        // --- Update User (Main Info) ---
        // On ne recupere que les champs autorisés à la modification
        $userInput = $this->request->getPost(['firstname', 'lastname']);
        $user->fill($userInput);

        // --- Update Customer (Extra Info) ---
        // If customer record doesn't exist yet, create an empty entity
        if (!$customer) {
            $customer = new \App\Entities\Customer();
            $customer->user_id = $userId;
        }

        $customerInput = $this->request->getPost(['phone', 'birth_date']);
        $customer->fill($customerInput);

        // Check for changes in either entity
        if (! $user->hasChanged() && ! $customer->hasChanged()) {
             return redirect()->back()->with('message', 'Aucune modification détectée.');
        }

        // Wrap in transaction? For simplicity, we save sequentially.
        $successUser = true;
        if ($user->hasChanged()) {
            $successUser = $this->userModel->save($user);
        }

        $successCustomer = true;
        if ($customer->hasChanged()) {
            $successCustomer = $this->customerModel->save($customer);
        }

        if ($successUser && $successCustomer) {
             return redirect()->back()->with('message', 'Profil mis à jour.');
        }
        
        return redirect()->back()->withInput()->with('error', 'Erreur lors de la mise à jour.');
    }
}
