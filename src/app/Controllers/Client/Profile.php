<?php

namespace App\Controllers\Client;

use App\Entities\Customer; // Import nécessaire pour new Customer()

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
        
        // Chargement magique de userModel et customerModel
        $user     = $this->userModel->find($userId);
        $customer = $this->customerModel->find($userId);

        if (!$user) {
            return redirect()->back()->with('error', 'Utilisateur introuvable.');
        }

        // --- Mise à jour User (Table users) ---
        $userInput = $this->request->getPost(['firstname', 'lastname']);
        $user->fill($userInput);

        // --- Mise à jour Customer (Table customers) ---
        if (!$customer) {
            $customer = new Customer();
            $customer->user_id = $userId;
        }

        $customerInput = $this->request->getPost(['phone', 'birth_date']);

        // Nettoyage des données vides
        $customerInput['phone'] = empty($customerInput['phone']) ? null : $customerInput['phone'];
        $customerInput['birth_date'] = empty($customerInput['birth_date']) ? null : $customerInput['birth_date'];

        // Évite de marquer comme "changé" si la date est identique (gestion format objet vs string)
        if ($customer->birth_date && $customerInput['birth_date'] === $customer->birth_date->format('Y-m-d')) {
             unset($customerInput['birth_date']);
        }

        $customer->fill($customerInput);

        // Vérification des changements
        if (! $user->hasChanged() && ! $customer->hasChanged()) {
             return redirect()->back()->with('message', 'Aucune modification détectée.');
        }

        // Sauvegarde séquentielle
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