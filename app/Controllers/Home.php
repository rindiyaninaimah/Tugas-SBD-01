<?php

namespace App\Controllers;

use App\Models\ProductModel; // Pastikan kamu sudah buat ProductModel

class Home extends BaseController
{
    protected $productModel;

    public function __construct()
    {
        // Panggil model product
        $this->productModel = new ProductModel();
    }

    public function index()
    {
        $data = [
            'title'   => 'Home - Toko',
            'product' => $this->productModel->findAll(), // Ambil semua data produk dari db_ci4
            'isi'     => 'v_home' // File view utama kamu
        ];
        
        return view('layout/v_wrapper', $data); // Sesuaikan dengan template layoutingmu
    }
}