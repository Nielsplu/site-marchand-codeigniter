<?php

use App\Models\AdministratorModel;
<<<<<<< HEAD
use App\Models\CustomerModel;
use App\Models\SellerModel;
=======
use App\Models\SellerModel;
use App\Models\CustomerModel;
>>>>>>> 14-creaton-vue-vendeur-gestion-de-l-uploads-des-images
use App\Enums\UserRole;

function user_role(): ?UserRole
{
    static $currentRole = null;
    if ($currentRole !== null) return $currentRole;

    $session = session();
    if (!$session->get('is_logged_in')) return null;

    $currentRole = UserRole::tryFrom($session->get('role') ?? '');
    return $currentRole;
}

function user_data(): ?object
{
    static $data = null;
    if ($data !== null) return $data;

    $role = user_role();
    $id = session()->get('user_id');

    if (!$role || !$id) return null;

    $model = match($role) {
        UserRole::ADMIN   => new AdministratorModel(),
<<<<<<< HEAD
        UserRole::SELLER => new SellerModel(),
=======
        UserRole::SELLER  => new SellerModel(),
>>>>>>> 14-creaton-vue-vendeur-gestion-de-l-uploads-des-images
        UserRole::CLIENT  => new CustomerModel(),
    };

    $data = $model->find($id);
    return $data;
}

function login_user(int $id, UserRole $role)
{
    session()->regenerate();
    session()->set([
        'user_id'      => $id,
        'role'         => $role->value, // IMPORTANT: on stocke la string 'admin'
        'is_logged_in' => true
    ]);
}

function logout_user()
{
    session()->destroy();
}