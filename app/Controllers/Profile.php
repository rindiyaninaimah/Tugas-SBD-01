<?php

namespace App\Controllers;

class Profile extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'username' => session()->get('username'),
            'role'     => session()->get('role'),
            'email'    => session()->get('email'),
            'login_at' => session()->get('login_at')
        ];

        return view('v_profile', $data);
    }
}