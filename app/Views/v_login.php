<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Login - Toko Laptop</title>

  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
  <link href="<?= base_url('NiceAdmin/assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('NiceAdmin/assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">
  <link href="<?= base_url('NiceAdmin/assets/css/style.css') ?>" rel="stylesheet">
</head>

<body class="bg-light">

  <main>
    <div class="container">
      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

              <div class="d-flex justify-content-center py-4">
                <a href="<?= base_url('/') ?>" class="logo d-flex align-items-center w-auto text-decoration-none">
                  <span class="d-none d-lg-block h3 fw-bold text-primary">Toko Laptop</span>
                </a>
              </div>

              <div class="card mb-3">
                <div class="card-body">

                  <div class="pt-4 pb-2">
                    <h5 class="card-title text-center pb-0 fs-4">Login ke Akun Anda</h5>
                    <p class="text-center small text-muted">Masukkan username & password untuk masuk</p>
                  </div>

                  <?php if (session()->getFlashdata('failed')) : ?>
                    <div class="alert alert-danger text-center small" role="alert">
                      <?= session()->getFlashdata('failed'); ?>
                    </div>
                  <?php endif; ?>

                  <form class="row g-3 needs-validation" action="<?= base_url('login') ?>" method="POST" novalidate>
                    <?= csrf_field(); ?>

                    <div class="col-12">
                      <label for="yourUsername" class="form-label">Username</label>
                      <div class="input-group has-validation">
                        <span class="input-group-text" id="inputGroupPrepend">@</span>
                        <input type="text" name="username" id="yourUsername" class="form-control" required minlength="6">
                        <div class="invalid-feedback">Username wajib diisi (Minimal 6 karakter)!</div>
                      </div>
                    </div>

                    <div class="col-12">
                      <label for="yourPassword" class="form-label">Password</label>
                      <input type="password" name="password" id="yourPassword" class="form-control" required minlength="7">
                      <div class="invalid-feedback">Password wajib diisi (Minimal 7 karakter)!</div>
                    </div>

                    <div class="col-12">
                      <button class="btn btn-primary w-100" type="submit">Login</button>
                    </div>
                    
                    <div class="col-12 text-center">
                      <p class="small mb-0"><a href="<?= base_url('/') ?>" class="text-decoration-none">← Kembali ke Toko</a></p>
                    </div>
                  </form>

                </div>
              </div>

            </div>
          </div>
        </div>
      </section>
    </div>
  </main>

  <script src="<?= base_url('NiceAdmin/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
  <script src="<?= base_url('NiceAdmin/assets/js/main.js') ?>"></script>

</body>
</html>