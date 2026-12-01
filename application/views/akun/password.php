<div class="container">
  <div class="row g-4">
    <aside class="col-lg-3"><?php $this->load->view('akun/_nav'); ?></aside>
    <div class="col-lg-9">
      <h3 class="section-title mb-4">Ganti Password</h3>
      <div class="panel p-4" style="max-width:520px">
        <?php if (!empty($pw_error)): ?><div class="alert alert-danger py-2"><?= html_escape($pw_error) ?></div><?php endif; ?>
        <?= validation_errors('<div class="alert alert-danger py-2 mb-2">', '</div>') ?>
        <?= form_open('akun/password') ?>
          <div class="mb-3"><label class="form-label">Password Lama</label><input type="password" name="old_password" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Password Baru (min. 6 karakter)</label><input type="password" name="new_password" class="form-control" minlength="6" required></div>
          <div class="mb-3"><label class="form-label">Ulangi Password Baru</label><input type="password" name="confirm" class="form-control" minlength="6" required></div>
          <button class="btn btn-brand">Simpan</button>
        <?= form_close() ?>
      </div>
    </div>
  </div>
</div>
