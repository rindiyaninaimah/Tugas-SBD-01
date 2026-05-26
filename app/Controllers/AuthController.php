<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

use App\Models\UserModel; 

class AuthController extends BaseController
{
    protected $userModel;

    function __construct()
    {
        helper('form');
        $this->userModel = new UserModel();
    }

    public function login()
    {
        if ($this->request->getPost()) {
            
            // 1. Tentukan Rules Sesuai Perintah Modul
            $rules = [
                'username' => 'required|min_length[6]',
                'password' => 'required|min_length[7]|numeric',
            ];

            // 2. Jalankan Pengecekan Fungsi validate() Sesuai Logika Modul
            if ($this->validate($rules)) {
                
                // JIKA TRUE: Ambil data inputan dari form
                $username = $this->request->getVar('username');
                $password = $this->request->getVar('password');

                // Cari data user di database berdasarkan username yang diinput
                $dataUser = $this->userModel->where(['username' => $username])->first();

                if ($dataUser) {
                    // Cek kesesuaian password (pastikan di database datanya di-hash atau disesuaikan)
                    // Jika di database kamu menggunakan MD5, ganti password_verify ini menjadi: if (md5($password) === $dataUser['password'])
                    if (password_verify($password, $dataUser['password'])) {
                        
                        session()->set([
                            'username'   => $dataUser['username'],
                            'role'       => $dataUser['role'],
                            'isLoggedIn' => TRUE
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
                // JIKA FALSE: Tampilkan semua list pesan error bawaan sistem pada flashdata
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
        return redirect()->to(base_url('login'));
    }
}