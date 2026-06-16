<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        // Data disesuaikan 100% dengan kolom database 'db_ci4' milikmu
        $data = [
            [
                'nama_produk' => 'ASUS TUF A15 FA506NF',
                'harga'       => 10899000,
                'stok'        => 5,
                'deskripsi'   => 'Laptop gaming gahar cocok buat ngerjain PWL biar ga nangis.',
            ],
            [
                'nama_produk' => 'Asus Vivobook 14 A1404ZA',
                'harga'       => 6899000,
                'stok'        => 7,
                'deskripsi'   => 'Laptop stylish, enteng, cocok buat kuliah Informatika.',
            ],
            [
                'nama_produk' => 'Lenovo IdeaPad Slim 3-14IAU7',
                'harga'       => 6299000,
                'stok'        => 5,
                'deskripsi'   => 'Laptop multimedia standar yang ramah di kantong mahasiswa.',
            ]
        ];

        foreach ($data as $item) {
            // insert data ke tabel product
            $this->db->table('product')->insert($item);
        }
    }
}