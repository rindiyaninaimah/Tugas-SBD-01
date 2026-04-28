<?= $this->extend('components/layout_clear') ?>

<?= $this->section('main') ?>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <h1>Login</h1>
                <form action="<?= base_url('login') ?>" method="post">
                    <div class="mb-3">
                        <input type="text" name="username" class="form-control" placeholder="Username" required>
                    </div>
                    <div class="mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>