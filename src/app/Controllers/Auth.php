<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AuthModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->has('user')) {
            return redirect()->to('/');
        }
        return view('login');
    }

    public function attemptLogin()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $authModel = new AuthModel();
        $user = $authModel->checkConnection($email, $password);

        if ($user) {
            session()->set('user', $user);
            return redirect()->to('/'); 
        } else {
            return redirect()->back()->withInput()->with('error', 'Email ou mot de passe incorrect.');
        }
    }

    public function register()
    {
        if (session()->has('user')) {
            return redirect()->to('/');
        }
        return view('register');
    }

    public function attemptRegister()
    {
        // Validation des champs non liés au modèle directement ou vérifications supplémentaires
        $rules = [
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $authModel = new AuthModel();
        
        $role = $this->request->getPost('role');
        $roleValue = ($role === 'vendeur') ? 'SELLER' : 'CUSTOMER';
        $sellerData = null;

        if ($roleValue === 'SELLER') {
            $sellerData = [
                'shop_name' => $this->request->getPost('shop_name'),
                'shop_description' => $this->request->getPost('shop_description'),
                'siret' => $this->request->getPost('siret'),
            ];

            // Validation spécifique vendeur avant de tenter l'insertion globale
            $sellerModel = new \App\Models\SellerModel();
            if (!$sellerModel->validate($sellerData)) {
                return redirect()->back()->withInput()->with('errors', $sellerModel->errors());
            }
        }
        
        $data = [
            'lastname'  => $this->request->getPost('lastname'),
            'firstname' => $this->request->getPost('firstname'),
            'email'     => $this->request->getPost('email'),
            'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'      => $roleValue
        ];


        if ($authModel->registerUser($data, $sellerData)) {
            // Auto login or redirect to login
            return redirect()->to('auth/login')->with('success', 'Inscription réussie ! Connectez-vous.');
        } else {
            return redirect()->to('auth/register')->withInput()->with('errors', $authModel->errors());
        }
    }

    public function logout()
    {
        logout_user();
        return redirect()->to('/');
    }
}
