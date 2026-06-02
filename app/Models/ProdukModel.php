<?php

namespace App\Models; // Pastikan namespace-nya App\Models

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table      = 'produk'; // Pastikan nama tabel di database kamu benar
    protected $primaryKey = 'id';     // Sesuaikan dengan primary key di tabel

    protected $allowedFields    = ['nama','harga','jumlah','foto']; // Sesuaikan dengan kolom tabel
}