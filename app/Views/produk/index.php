<?= $this->extend('layout') ?>
<?= $this->section('content') ?> 

<?php if (session()->getFlashData('success')) { ?>
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <?= session()->getFlashData('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php } ?>

<?php if (session()->getFlashData('failed')) { ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= session()->getFlashData('failed') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php } ?>

<div class="pagetitle">
    <h1>Tabel Data Produk</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Rumah</a></li>
            <li class="breadcrumb-item active">Produk</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body pt-3">

                    <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">
                        Tambah Data
                    </button>

                    <table class="table datatable">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Nama</th>
                                <th scope="col">Harga</th>
                                <th scope="col">Jumlah</th>
                                <th scope="col">Foto</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $index => $produk) : ?>
                                <tr>
                                    <th scope="row"><?php echo $index + 1 ?></th>
                                    <td><?php echo $produk['nama'] ?? $produk['nama_produk'] ?></td>
                                    <td><?php echo "Rp " . number_format($produk['harga'], 0, ',', '.') ?></td>
                                    <td><?php echo $produk['jumlah'] ?? $produk['stok'] ?> Unit</td>
                                    <td>
                                        <?php 
                                        $foto_laptop = $produk['foto'] ?? '';
                                        if (empty($foto_laptop) || !file_exists("img/" . $foto_laptop)) {
                                            $foto_laptop = 'asus_tuf_a15.jpg';
                                            if (strpos(strtolower($produk['nama'] ?? ''), 'vivobook') !== false) {
                                                $foto_laptop = 'asus_vivobook_14.jpg';
                                            } elseif (strpos(strtolower($produk['nama'] ?? ''), 'lenovo') !== false) {
                                                $foto_laptop = 'lenovo_idepad_slim_3.jpg';
                                            }
                                        }
                                        ?>
                                        <img src="<?php echo base_url() . "img/" . $foto_laptop ?>" width="100" class="img-thumbnail">
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#editModal-<?= $produk['id'] ?>">
                                            Ubah
                                        </button>
                                        <form action="<?= base_url('produk/delete/' . $produk['id']) ?>" method="post" class="d-inline" onclick="return confirm('Yakin hapus data ini ?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </td>
                                </tr>

                                <?= $this->include('produk/modal_edit') ?>

                            <?php endforeach ?>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->include('produk/modal_add') ?>

<?= $this->endSection() ?>