<?php
$hlm = "Home";
if(uri_string()!=""){ $hlm = ucwords(uri_string()); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>- Toko - <?php echo $hlm ?></title>
  <link href="<?= base_url()?>NiceAdmin/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= base_url()?>NiceAdmin/assets/css/style.css" rel="stylesheet">
</head>
<body> 
  <main>
    <?= $this->renderSection('main') ?> 
  </main>
  <script src="<?= base_url()?>NiceAdmin/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>

