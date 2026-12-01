<?php $this->load->view('layouts/head'); ?>
<body class="nc">
<?php
$seg = (string) $this->uri->segment(1);
$logged = !empty($auth_user_id);
$first = $logged ? html_escape(strtok($auth_user_name, ' ')) : 'Pecinta Pisang';
?>
<div class="nc-app">
<header class="nc-top">
  <button class="nc-icon" type="button" data-bs-toggle="offcanvas" data-bs-target="#ncMenu" aria-label="Buka menu"><i class="bi bi-list"></i></button>
  <a class="nc-brand" href="<?= site_url() ?>">
    <small>Hai, <?= $first ?>!</small>
    <strong><?= html_escape(site('name')) ?></strong>
    <span>Crunchy, Healthy, Delicious</span>
  </a>
  <?php if (!empty($auth_is_staff)): ?>
  <a class="nc-icon" href="<?= site_url($auth_is_admin ? 'admin/pesanan' : staff_home()) ?>" aria-label="Area kerja"><i class="bi bi-speedometer2"></i></a>
  <?php else: ?>
  <a class="nc-icon" href="<?= site_url('keranjang') ?>" aria-label="Keranjang"><i class="bi bi-bag"></i><?php if ($cart_count > 0): ?><em><?= (int) $cart_count ?></em><?php endif; ?></a>
  <?php endif; ?>
</header>
<div class="offcanvas offcanvas-start" tabindex="-1" id="ncMenu" aria-label="Menu" style="background:var(--cream);border-radius:0 24px 24px 0">
  <div class="offcanvas-header"><h5 class="offcanvas-title brand-font fs-3" style="color:var(--orange)"><?= html_escape(site('name')) ?></h5><button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button></div>
  <div class="offcanvas-body pt-0">
    <div class="list-group list-group-flush rounded-4 overflow-hidden">
      <a class="list-group-item list-group-item-action" href="<?= site_url() ?>"><i class="bi bi-house-door me-2"></i>Beranda</a>
      <a class="list-group-item list-group-item-action" href="<?= site_url('produk') ?>"><i class="bi bi-grid me-2"></i>Menu keripik</a>
      <?php if (empty($auth_is_staff)): ?><a class="list-group-item list-group-item-action" href="<?= site_url('keranjang') ?>"><i class="bi bi-bag me-2"></i>Keranjang</a><?php endif; ?>
      <a class="list-group-item list-group-item-action" href="<?= site_url('cek-pesanan') ?>"><i class="bi bi-truck me-2"></i>Lacak pesanan</a>
      <a class="list-group-item list-group-item-action" href="<?= site_url('rewards') ?>"><i class="bi bi-gift me-2"></i>Rewards</a>
      <?php if ($logged): ?>
        <a class="list-group-item list-group-item-action" href="<?= site_url('akun/pesanan') ?>"><i class="bi bi-receipt me-2"></i>Pesanan saya</a>
        <a class="list-group-item list-group-item-action" href="<?= site_url('logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a>
      <?php elseif ($auth_is_admin): ?>
        <a class="list-group-item list-group-item-action" href="<?= site_url('admin') ?>"><i class="bi bi-speedometer2 me-2"></i>Panel admin</a>
        <a class="list-group-item list-group-item-action" href="<?= site_url('logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a>
      <?php else: ?>
        <a class="list-group-item list-group-item-action" href="<?= site_url('login') ?>"><i class="bi bi-box-arrow-in-right me-2"></i>Masuk</a>
        <a class="list-group-item list-group-item-action" href="<?= site_url('daftar') ?>"><i class="bi bi-person-plus me-2"></i>Daftar member</a>
      <?php endif; ?>
    </div>
  </div>
</div>
<main>
  <?php $this->load->view('layouts/flash'); ?>
