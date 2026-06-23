<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="pagetitle">
  <h1>Keranjang</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
      <li class="breadcrumb-item active">Keranjang</li>
    </ol>
  </nav>
</div>

<?php if (session()->getFlashData('success')) : ?>
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
        <i class="bi bi-check-circle me-2"></i>
        <?= session()->getFlashData('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?> 

<div class="card border-0 shadow-sm mt-3">
  <div class="card-body pt-3">
    <h5 class="card-title p-0 mb-4" style="font-size: 20px; font-weight: 600; color: #012970;">Keranjang</h5>

    <?= form_open('keranjang/edit') ?>
    <div class="table-responsive">
        <table class="table align-middle table-hover" style="border-color: #eee;">
            <thead>
                <tr style="font-size: 14px; color: #444444; font-weight: 600;">
                    <th scope="col" style="width: 30%;">Nama</th>
                    <th scope="col" class="text-center" style="width: 15%;">Foto</th>
                    <th scope="col" style="width: 15%;">Harga</th>
                    <th scope="col" style="width: 15%;">Jumlah</th>
                    <th scope="col" style="width: 15%;">Subtotal</th>
                    <th scope="col" class="text-center" style="width: 10%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 1;
                if (!empty($items)) :
                    foreach ($items as $index => $item) :
                        // Ambil nama laptop untuk deteksi aman
                        $namaLaptop = $item['name'] ?? 'Nama Laptop Tidak Diketahui';
                        $namaLaptopKecil = strtolower($namaLaptop);

                        // Proteksi Gambar: Ambil dari opsi default cart, kalau kosong/bermasalah di-bypass ke nama file aslimu
                        $namaFoto = $item['options']['foto'] ?? '';
                        
                        if (strpos($namaLaptopKecil, 'lenovo') !== false || strpos($namaLaptopKecil, 'ideapad') !== false) {
                            $namaFoto = 'lenovo_idepad_slim_3.jpg'; // Pas dengan file asli kamu yang ada angka 3!
                        } elseif (strpos($namaLaptopKecil, 'tuf') !== false) {
                            $namaFoto = 'asus_tuf_a15.jpg';
                        } elseif (strpos($namaLaptopKecil, 'vivobook') !== false) {
                            $namaFoto = 'asus_vivobook_14.jpg';
                        }

                        if (empty($namaFoto)) {
                            $namaFoto = 'default.jpg';
                        }
                ?>
                        <tr style="font-size: 14px; color: #444444;">
                            <td style="font-weight: 500; color: #012970;">
                                <?= $namaLaptop ?>
                            </td>
                            
                            <td class="text-center">
                                <img src="<?= base_url("img/" . $namaFoto) ?>" alt="Foto Laptop" class="img-fluid" style="max-height: 60px; object-fit: contain;">
                            </td>
                            
                            <td>
                                <?= str_replace("Rp", "IDR", number_to_currency($item['price'], 'IDR')) ?>
                            </td> 
                            
                            <td>
                                <input type="number" min="1" name="qty<?= $i++ ?>" class="form-control form-control-sm text-center" value="<?= $item['qty'] ?>" style="width: 80px;">
                            </td>
                            
                            <td style="font-weight: 600;">
                                <?= str_replace("Rp", "IDR", number_to_currency($item['subtotal'], 'IDR')) ?>
                            </td>
                            
                            <td class="text-center">
                                <a href="<?= base_url('keranjang/delete/' . $item['rowid']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus produk ini dari keranjang?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                <?php
                    endforeach;
                else :
                ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Keranjang belanja kamu masih kosong.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div> 

    <div class="alert alert-info border-0 mt-3 p-3" style="background-color: #d1f2f9; color: #04414d; font-weight: 600; font-size: 15px; border-radius: 6px;">
        Total = <?= str_replace("Rp", "IDR", number_to_currency($total, 'IDR')) ?>
    </div>

    <div class="mt-4 d-flex gap-2 flex-wrap">
        <button type="submit" class="btn btn-primary fw-semibold px-3" style="font-size: 14px;">Perbarui Keranjang</button>
        
        <a class="btn btn-warning text-dark fw-semibold px-3" style="font-size: 14px;" href="<?= base_url('keranjang/clear') ?>" onclick="return confirm('Yakin ingin mengosongkan keranjang?')">Kosongkan Keranjang</a> 
        
        <?php if (!empty($items)) : ?>
            <a class="btn btn-success fw-semibold px-3" style="font-size: 14px;" href="<?= base_url('checkout') ?>">Selesai Belanja</a>
        <?php endif; ?>
    </div>
    <?= form_close() ?>

  </div>
</div>

<?= $this->endSection() ?>