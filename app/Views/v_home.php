<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    // Cari elemen sidebar pembungkus di NiceAdmin
    var sidebarNav = document.getElementById("sidebar-nav");
    
    if (sidebarNav) {
      // Cek dulu apakah menu Profile sudah ada atau belum, biar ga double
      if (!document.getElementById("menu-profile")) {
        var menuTambahan = `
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
        // Suntikkan langsung ke dalam list sidebar paling bawah
        sidebarNav.insertAdjacentHTML('beforeend', menuTambahan);
      }
    }
  });
</script>

<h5 class="card-title">Daftar Produk</h5>

<div class="row">
    <?php foreach ($products as $key => $item) : ?>        
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-0">
                
                <div class="p-3 text-center" style="background-color: #f8f9fa; min-height: 180px; display: flex; align-items: center; justify-content: center;">
                    <img src="<?= base_url() . "img/" . $item['foto'] ?>" alt="<?= $item['nama'] ?>" class="img-fluid" style="max-height: 140px; object-fit: contain;">
                </div>
                
                <div class="card-body pt-3">
                    <h6 class="p-0 mb-1" style="font-size: 14px; font-weight: 600; color: #012970;">
                        <?= $item['nama'] ?>
                    </h6>
                    <p class="text-muted small mb-0">
                        <?= $item['harga'] ?>
                    </p>
                </div>

            </div>
        </div> 
    <?php endforeach ?> 
</div>            

<?= $this->endSection() ?>