<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    var sidebarNav = document.getElementById("sidebar-nav");
    
    if (sidebarNav) {
      // 1. Bersihkan semua isi sidebar bawaan lama terlebih dahulu
      sidebarNav.innerHTML = '';

      // 2. Suntikkan menu baru yang super bersih (Hanya: Home, Keranjang, Profile, FAQ, Contact)
      var menuBaru = `
        <li class="nav-item">
          <a class="nav-link" href="<?= base_url('/') ?>">
            <i class="bi bi-house"></i>
            <span>Home</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link collapsed" href="<?= base_url('keranjang') ?>">
            <i class="bi bi-cart"></i>
            <span>Keranjang</span>
          </a>
        </li>

        <li class="nav-item" id="menu-profile">
          <a class="nav-link collapsed" href="<?= base_url('profile') ?>">
            <i class="bi bi-person"></i>
            <span>Profile</span>
          </a>
        </li>

        <li class="nav-item" id="menu-faq">
          <a class="nav-link collapsed" href="<?= base_url('faq') ?>">
            <i class="bi bi-question-circle"></i>
            <span>FAQ</span>
          </a>
        </li>

        <li class="nav-item" id="menu-contact">
          <a class="nav-link collapsed" href="<?= base_url('contact') ?>">
            <i class="bi bi-envelope"></i>
            <span>Contact</span>
          </a>
        </li>
      `;
      
      // Masukkan menu baru ke dalam sidebar
      sidebarNav.innerHTML = menuBaru;
    }
  });
</script>

<div class="pagetitle">
  <h1>Home</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item active">Home</li>
    </ol>
  </nav>
</div>

<div class="card border-0 shadow-sm mt-3">
  <div class="card-body pt-3">
    <h5 class="card-title p-0 mb-2" style="font-size: 20px; font-weight: 600; color: #012970;">Home</h5>
    <h6 class="mb-4" style="font-weight: 600; color: #444444;">Daftar Produk</h6>

    <div class="row">
        <?php foreach ($products as $key => $item) : ?>        
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm border-0" style="background: #fff;">
                    
                    <div class="p-3 text-center" style="background-color: #f8f9fa; min-height: 180px; display: flex; align-items: center; justify-content: center; border-radius: 8px;">
                    <?php 
                    // Menentukan gambar berdasarkan index ke-berapapun produk tampil
                    if ($key == 0) {
                        $namaFoto = 'asus_tuf_a15.jpg';
                    } elseif ($key == 1) {
                        $namaFoto = 'asus_vivobook_14.jpg';
                    } elseif ($key == 2) {
                        // Diarahkan pas ke nama file aslimu yang ada angka 3-nya
                        $namaFoto = 'lenovo_idepad_slim_3.jpg'; 
                    } else {
                        $namaFoto = (!empty($item['foto'])) ? $item['foto'] : 'default.jpg';
                    }

                    // Menggunakan nama_produk agar tidak memicu error array undefined
                    $namaLaptop = $item['nama_produk'] ?? 'Nama Laptop Tidak Tersedia';
                    ?>
                    <img src="<?= base_url("img/" . $namaFoto) ?>" alt="<?= $namaLaptop ?>" class="img-fluid" style="max-height: 140px; object-fit: contain;">
                    </div>

                    <div class="card-body pt-3 px-2">
                        <h6 class="p-0 mb-1" style="font-size: 14px; font-weight: 500; color: #012970; line-height: 1.4;">
                            <?= $namaLaptop ?>
                        </h6>
                        <p class="text-danger small mb-0" style="font-size: 14px; font-weight: 600;">
                            IDR <?= number_format($item['harga'] ?? 0, 0, ',', '.') ?>
                        </p>
                    </div>

                </div>
            </div> 
        <?php endforeach ?> 
    </div>
  </div>
</div>

<?= $this->endSection() ?>