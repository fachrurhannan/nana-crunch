<?php $pct = (int) site('first_discount'); $fimg = !empty($feature) ? product_image($feature->image) : NULL; ?>
<form class="nc-search" action="<?= site_url('produk') ?>" method="get" role="search">
  <label><i class="bi bi-search"></i><input type="search" name="q" placeholder="Cari rasa favoritmu..." aria-label="Cari rasa keripik"></label>
  <a class="nc-icon" href="<?= site_url('produk') ?>" aria-label="Lihat semua menu"><i class="bi bi-sliders"></i></a>
</form>

<a class="nc-banner" href="<?= site_url('produk') ?>">
  <img src="<?= base_url('assets/img/banner-nana-crunch.jpg') ?>" alt="Nana Crunch Keripik Pisang, camilan alami yang selalu dinanti">
  <span class="btn btn-brand">Pesan sekarang <i class="bi bi-arrow-right-circle-fill ms-1"></i></span>
</a>

<?php $this->load->view('produk/_cats', array('categories' => $categories, 'cur_cat' => 0)); ?>

<div class="nc-head"><h2>Pilihan populer</h2><a href="<?= site_url('produk') ?>">Lihat semua <i class="bi bi-arrow-right"></i></a></div>
<?php if (empty($latest)): ?>
  <div class="panel p-5 text-center text-muted">Belum ada produk. Tambahkan lewat halaman admin.</div>
<?php else: ?>
  <div class="nc-grid">
    <?php foreach ($latest as $p): ?><div><?php $this->load->view('produk/_card', array('p' => $p)); ?></div><?php endforeach; ?>
  </div>
<?php endif; ?>

<?php if ($pct > 0): ?>
<section class="nc-offer" aria-label="Penawaran eksklusif">
  <div class="tx">
    <small>Penawaran eksklusif</small>
    <h3>Diskon <?= $pct ?>% pesanan pertama</h3>
    <p>Khusus member baru, untuk semua rasa.</p>
    <a class="btn btn-brand" href="<?= site_url(empty($auth_user_id) ? 'daftar' : 'produk') ?>"><?= empty($auth_user_id) ? 'Daftar member' : 'Pesan sekarang' ?></a>
  </div>
  <span class="pct"><span><?= $pct ?>%<small>OFF</small></span></span>
  <?php if ($fimg): ?><img class="pk" src="<?= $fimg ?>" alt="" width="112" loading="lazy"><?php endif; ?>
</section>
<?php endif; ?>
