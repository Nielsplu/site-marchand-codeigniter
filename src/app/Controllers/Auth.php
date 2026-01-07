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
        $userModel = new UserModel();
        
        $role = $this->request->getPost('role');
        $roleValue = ($role === 'vendeur') ? 'SELLER' : 'CUSTOMER';
        
        $data = [
            'lastname'  => $this->request->getPost('lastname'),
            'firstname' => $this->request->getPost('firstname'),
            'email'     => $this->request->getPost('email'),
            'password'  => $this->request->getPost('password'),
            'role'      => $roleValue
        ];

        if ($userModel->save($data)) {
            // Auto login or redirect to login
            return redirect()->to('auth/login')->with('success', 'Inscription réussie ! Connectez-vous.');
        } else {
            return redirect()->to('auth/register')->withInput()->with('errors', $userModel->errors());
        }
    }

    public function logout()
    {
        session()->remove('user');
        return redirect()->to('/');
    }
}
