<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<main id="main" class="main">

    <div class="pagetitle">
        <h1>Profile</h1>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body pt-3">
                <h5 class="card-title">Profil Pengguna</h5>
                
                <ul class="list-unstyled">
                    <li class="mb-2"><strong>Username:</strong> <?= session()->get('username') ?></li>
                    <li class="mb-2"><strong>Role:</strong> <?= session()->get('role') ?></li>
                    <li class="mb-2"><strong>Email:</strong> <?= session()->get('email') ?></li>
                    <li class="mb-2"><strong>Waktu Login:</strong> <?= session()->get('login_at') ?></li>
                    <li class="mb-2"><strong>Status Login:</strong> <span class="badge bg-success">Sudah Login</span></li>
                </ul>
            </div>
        </div>
    </section>

</main>

<?= $this->endSection() ?>