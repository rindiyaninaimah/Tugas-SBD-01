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
        helper(['form', 'url']);
        $this->userModel = new UserModel();
    }

    public function login()
    {
        // Jika user sudah login, langsung lempar ke dashboard, gausah ke halaman login lagi
        if (session()->get('isLoggedIn')) {
            return redirect()->to(base_url('/'));
        }

        // Cek jika form disubmit (POST)
        if ($this->request->is('post') || $this->request->getPost()) {
            
            // 1. Tentukan Rules Sesuai Perintah Modul
            $rules = [
                'username' => 'required|min_length[6]',
                'password' => 'required|min_length[7]',
            ];

            // 2. Jalankan Pengecekan Fungsi validate()
            if ($this->validate($rules)) {
                
                $username = $this->request->getVar('username');
                $password = $this->request->getVar('password');
                // HAPUS ATAU BERI KOMENTAR KODE INI SEKARANG:
                //$passwordBaruHash = password_hash('12345678', PASSWORD_BCRYPT);
                //$this->userModel->update(1, [
                //   'username' => 'pudjiastuti.ani',
                //    'password' => $passwordBaruHash
                //]);
                //echo "Username berhasil diubah jadi: pudjiastuti.ani & Password jadi: 12345678 !";
                //die();

                // Cari data user di database
                $dataUser = $this->userModel->where(['username' => $username])->first();

                if ($dataUser) {
                    // Cek kesesuaian password (menggunakan password_verify)
                    if (password_verify($password, $dataUser['password'])) {
                        
                        session()->set([
                            'username'   => $dataUser['username'],
                            'role'       => $dataUser['role'],
                            'isLoggedIn' => TRUE
                        ]);

                        return redirect()->to(base_url('/'));
                    } else {
                        session()->setFlashdata('failed', 'Username & Password Salah');
                        return redirect()->to(base_url('login'));
                    }
                } else {
                    session()->setFlashdata('failed', 'Username Tidak Ditemukan');
                    return redirect()->to(base_url('login'));
                }
                
            } else {
                // JIKA VALIDASI GAGAL (Karakter kurang, dll)
                session()->setFlashdata('failed', $this->validator->listErrors());
                return redirect()->to(base_url('login'));
            }
        }

        // JIKA HANYA DIAKSES BIASA (GET), LANGSUNG TAMPILKAN VIEW LOGIN
        return view('v_login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'));
    }
}