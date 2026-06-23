<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ProductModel;

class ProdukController extends BaseController
{
    protected $productModel; 

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    public function index()
    {
        // Diubah ke 'v_home' agar halaman utama mengarah ke file view home barumu
        return view('v_home', [
            'products' => $this->productModel->findAll()
        ]);
    }

    public function create()
    {
        $dataFoto = $this->request->getFile('foto');

        $dataForm = [
            'nama'   => $this->request->getPost('nama'),
            'harga'  => $this->request->getPost('harga'),
            'jumlah' => $this->request->getPost('jumlah') 
        ];

        if ($dataFoto->isValid()) {
            $fileName = $dataFoto->getRandomName(); 
            $dataFoto->move('img/', $fileName);
            
            $dataForm['foto'] = $fileName;
        }

        $this->productModel->insert($dataForm);

        return redirect()->to(base_url('/'))->with('success', 'Data Berhasil Ditambah');
    }

    public function edit($id)
    {
        $dataProduk = $this->productModel->find($id);

        $dataForm = [
            'nama'   => $this->request->getPost('nama'),
            'harga'  => $this->request->getPost('harga'),
            'jumlah' => $this->request->getPost('jumlah') 
        ];

        if ($this->request->getPost('check') == 1) {
            if ($dataProduk['foto'] != '' and file_exists("img/" . $dataProduk['foto'] . "")) {
                unlink("img/" . $dataProduk['foto']);
            }

            $dataFoto = $this->request->getFile('foto');

            if ($dataFoto->isValid()) {
                $fileName = $dataFoto->getRandomName();
                $dataFoto->move('img/', $fileName);
                
                $dataForm['foto'] = $fileName;
            }
        }

        $this->productModel->update($id, $dataForm);

        return redirect()->to(base_url('/'))->with('success', 'Data Berhasil Diubah');
    }

    public function delete($id)
    {
        $dataProduk = $this->productModel->find($id);
        $this->productModel->delete($id);

        return redirect()->to(base_url('/'))->with('success', 'Data Berhasil Dihapus');
    }

    // ==========================================
    // KODE TAMBAHAN UNTUK SIDEBAR DI TARUH DI SINI:
    // ==========================================

    public function profile()
    {
        return view('v_profile'); // Mengarah ke file v_profile.php di app/Views/
    }

    public function faq()
    {
        return view('v_faq'); // Mengarah ke file v_faq.php di app/Views/
    }

    public function contact()
    {
        return view('v_contact'); // Mengarah ke file v_contact.php di app/Views/
    }
    
} // <--- Tanda kurung kurawal penutup class ini JANGAN SAMPAI HILANG