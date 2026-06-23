<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table          = 'product'; // Sudah disamakan dengan phpMyAdmin
    protected $primaryKey     = 'id';     
    protected $allowedFields  = ['nama', 'harga', 'jumlah', 'foto']; 

    // MATIKAN FITUR TIMESTAMPS & SOFT DELETES (Kunci perbaikan error)
    protected $useTimestamps  = false;
    protected $useSoftDeletes = false;
}