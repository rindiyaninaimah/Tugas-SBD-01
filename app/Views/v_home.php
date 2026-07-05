<?php helper('number'); ?>
<?= $this->extend('layout') ?>
<?= $this->section('content') ?>      
<?php
if (session()->getFlashData('success')) {
?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session()->getFlashData('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php
}
?>     
<div class="row g-4">
    <?php foreach ($products as $key => $item) : ?>
    <div class="col-lg-6">
        <?= form_open('keranjang') ?>
        <?php 
        // 1. Ambil nama produk dari database
        $nama_produk = $item['nama_produk'];
        
        // Gunakan stripos agar pencarian 'tuf' bisa mendeteksi 'ASUS TUF' (case-insensitive)
        if (stripos($nama_produk, 'tuf') !== false) {
            // Disamakan dengan nama file asli di foldermu
            $nama_file_gambar = "asus_tuf_a15.jpg"; 
        } elseif (stripos($nama_produk, 'vivobook') !== false) {
            $nama_file_gambar = "asus_vivobook_14.jpg"; 
        } elseif (stripos($nama_produk, 'yoga') !== false) {
            $nama_file_gambar = "laptop yoga slim 7i.jpg"; 
        } else {
            // Menggunakan ejaan file lenovo asli di foldermu: 'idepad' (tanpa huruf 'a' di tengah)
            $nama_file_gambar = "lenovo_idepad_slim_3.jpg"; 
        }

        // 2. Kirim datanya ke input hidden (sekarang data foto sudah terisi otomatis ke keranjang)
        echo form_hidden('id', $item['id']);
        echo form_hidden('nama', $item['nama_produk']); 
        echo form_hidden('harga', $item['harga']);
        echo form_hidden('foto', $nama_file_gambar); 
        ?>
        <div class="card h-100 shadow-sm">
            <div class="card-body text-center d-flex flex-column justify-content-between">
                <div>
                    <img src="<?= base_url('img/' . $nama_file_gambar) ?>" alt="Foto Produk" style="height: 180px; width: 100%; object-fit: contain; background-color: #f8f9fa;" class="img-fluid mb-3 rounded">
                    
                    <h5 class="card-title text-start fw-bold text-dark fs-6 mb-1"><?= $item['nama_produk'] ?></h5>
                </div>
                <div>
                    <p class="text-start fw-bold text-primary mb-2">Rp <?= number_format($item['harga'], 0, ',', '.') ?></p>
                    <button type="submit" class="btn btn-info rounded-pill w-100 mt-2 text-white fw-bold">Beli</button>
                </div>
            </div>
        </div>
        </form>
    </div>
    <?php endforeach; ?>
</div>
<?= $this->endSection() ?>