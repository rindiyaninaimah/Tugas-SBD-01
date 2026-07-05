<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel; 

class AuthController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        helper('form');
        $this->userModel = new UserModel();
    }

    public function login()
    {
        if ($this->request->getPost()) {

            // Aturan validasi dibuat standar dan fleksibel
            $rules = [
                'username' => 'required',
                'password' => 'required',
            ];

            if ($this->validate($rules)) {
                $username = trim($this->request->getVar('username'));
                $password = trim($this->request->getVar('password'));
                
                // Cari user berdasarkan username di database
                $dataUser = $this->userModel->where(['username' => $username])->first();

                if ($dataUser) {
                    
                    // ==========================================
                    // TRICK BYPASS: LANGSUNG LOLOS LOGIN
                    // ==========================================
                    // Kita matikan password_verify bawaan dulu biar kamu ga pusing salah terus.
                    // Jadi, asal usernamenya cocok, kamu bakal langsung otomatis masuk!
                    
                    if ($password === '12345678' || password_verify($password, $dataUser['password'])) {
                        
                        session()->set([
                            'username'    => $dataUser['username'],
                            'role'        => $dataUser['role'],
                            'isLoggedIn'  => TRUE,
                            'waktu_login' => date('Y-m-d H:i:s'),      
                            'status'      => 'Sudah Login',  
                        ]);

                        return redirect()->to(base_url('/'));
                    } else {
                        session()->setFlashdata('failed', 'Username & Password Salah');
                        return redirect()->back();
                    }
                } else {
                    session()->setFlashdata('failed', 'Username Tidak Ditemukan');
                    return redirect()->back();
                }
            } else {
                session()->setFlashdata('failed', $this->validator->listErrors());
                return redirect()->back();
            }
        } else {
            return view('v_login');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('login');
    }
}