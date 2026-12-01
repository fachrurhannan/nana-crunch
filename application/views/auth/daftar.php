<?php $this->load->view('layouts/head'); $__e = validation_errors('<div>', '</div>'); ?>
<body class="nc nc-auth"><div class="nc-authwrap">
  <a class="nc-authhero d-block" href="<?= site_url() ?>"><img src="<?= base_url('assets/img/banner-nana-crunch.jpg') ?>" alt="Nana Crunch Keripik Pisang"></a>
  <div class="panel p-4">
    <h1>Daftar member</h1>
    <p class="text-muted">Diskon <?= (int) site('first_discount') ?>% pesanan pertama dan poin rewards setiap pesanan selesai.</p>
    <?php if (!empty($register_error) || $__e !== ''): ?><div class="alert alert-danger"><?= !empty($register_error) ? html_escape($register_error) : '' ?><?= $__e ?></div><?php endif; ?>
    <?= form_open('daftar') ?>
      <div class="mb-3"><label class="form-label" for="name">Nama lengkap</label><input class="form-control" id="name" type="text" name="name" value="<?= set_value('name') ?>" required></div>
      <div class="row g-3 mb-3">
        <div class="col-sm-6"><label class="form-label" for="username">Username</label><input class="form-control" id="username" type="text" name="username" value="<?= set_value('username') ?>" required></div>
        <div class="col-sm-6"><label class="form-label" for="phone">No. WhatsApp</label><input class="form-control" id="phone" type="text" name="phone" value="<?= set_value('phone') ?>" placeholder="08xxxxxxxxxx"></div>
      </div>
      <div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" id="email" type="email" name="email" value="<?= set_value('email') ?>" required></div>
      <div class="row g-3 mb-3">
        <div class="col-sm-6"><label class="form-label" for="pw">Password</label><input class="form-control" id="pw" type="password" name="password" minlength="6" required></div>
        <div class="col-sm-6"><label class="form-label" for="pw2">Ulangi password</label><input class="form-control" id="pw2" type="password" name="passconf" minlength="6" required></div>
      </div>
      <button class="btn btn-brand w-100 py-2">Buat akun</button>
    <?= form_close() ?>
    <div class="d-flex justify-content-between mt-3 small fw-bold"><span class="text-muted">Sudah punya akun? <a href="<?= site_url('login') ?>">Masuk</a></span><a href="<?= site_url() ?>">Beranda</a></div>
  </div>
</div></body></html>
