<?php

namespace App\Controllers\Client;

use App\Controllers\BaseController;

class Profile extends BaseController
{
    public function index()
    {
        return view('client/profile/index');
    }

    public function update()
    {
        // Update profile logic
        return redirect()->to('client/profile')->with('success', 'Profile updated');
    }
}
