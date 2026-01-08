<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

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

        $userModel = new UserModel();
        $user = $userModel->checkConnection($email, $password);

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

        $userModel = new UserModel();
        
        $role = $this->request->getPost('role');
        $roleValue = ($role === 'vendeur') ? 'SELLER' : 'CUSTOMER';
        
        $data = [
            'lastname'  => $this->request->getPost('lastname'),
            'firstname' => $this->request->getPost('firstname'),
            'email'     => $this->request->getPost('email'),
            'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'      => $roleValue
        ];

        // Ensure we are passing an array, not Entity, to debug the SQL syntax issue
        $db = \Config\Database::connect();
        $builder = $db->table('users');

        if ($builder->insert($data)) {
            // Auto login or redirect to login
            return redirect()->to('auth/login')->with('success', 'Inscription réussie ! Connectez-vous.');
        } else {
            return redirect()->to('auth/register')->withInput()->with('errors', $db->error());
        }
    }

    public function logout()
    {
        session()->remove('user');
        return redirect()->to('/');
    }
}
