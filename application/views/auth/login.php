<?php $this->load->view('layouts/head'); $success_flash = $this->session->flashdata('success'); ?>
<body class="nc nc-auth"><div class="nc-authwrap">
  <a class="nc-authhero d-block" href="<?= site_url() ?>"><img src="<?= base_url('assets/img/banner-nana-crunch.jpg') ?>" alt="Nana Crunch Keripik Pisang"></a>
  <div class="panel p-4">
    <h1>Masuk</h1>
    <p class="text-muted">Member masuk untuk berbelanja dan kumpulkan poin. Staf juga masuk lewat sini.</p>
    <?php if ($success_flash): ?><div class="alert alert-success"><?= html_escape($success_flash) ?></div><?php endif; ?>
    <?php if (!empty($login_error)): ?><div class="alert alert-danger"><?= html_escape($login_error) ?></div><?php endif; ?>
    <form method="post" action="<?= site_url('auth/proses_login') ?>">
      <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
      <div class="mb-3"><label class="form-label" for="login">Username atau email</label><input class="form-control" id="login" name="login" autocomplete="username" autofocus required></div>
      <div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required></div>
      <button class="btn btn-brand w-100 py-2" type="submit">Masuk</button>
    </form>
    <div class="d-flex justify-content-between mt-3 small fw-bold"><a href="<?= site_url('daftar') ?>">Daftar member</a><a href="<?= site_url() ?>">Kembali ke beranda</a></div>
  </div>
</div></body></html>
