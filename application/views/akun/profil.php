<div class="container">
  <div class="row g-4">
    <aside class="col-lg-3"><?php $this->load->view('akun/_nav'); ?></aside>
    <div class="col-lg-9">
      <h3 class="section-title mb-4">Profil Saya</h3>
      <div class="panel p-4">
        <?= validation_errors('<div class="alert alert-danger py-2 mb-2">', '</div>') ?>
        <?= form_open('akun') ?>
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Nama Lengkap</label><input type="text" name="name" class="form-control" value="<?= set_value('name', $me->name) ?>" required></div>
            <div class="col-md-6"><label class="form-label">Username</label><input type="text" class="form-control" value="<?= html_escape($me->username) ?>" disabled></div>
            <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= set_value('email', $me->email) ?>" required></div>
            <div class="col-md-6"><label class="form-label">No. WhatsApp</label><input type="text" name="phone" class="form-control" value="<?= set_value('phone', $me->phone) ?>" required></div>
            <div class="col-12"><label class="form-label">Alamat Pengantaran (opsional)</label><textarea name="address" rows="3" class="form-control"><?= set_value('address', $me->address) ?></textarea></div>
          </div>
          <div class="mt-4 d-flex gap-2"><button class="btn btn-brand"><i class="bi bi-save"></i> Simpan</button></div>
        <?= form_close() ?>
      </div>
      <div class="row g-3 mt-1">
        <div class="col-sm-6"><div class="panel p-3 text-center"><div class="text-muted small">Total Pesanan</div><div class="fs-3 price"><?= (int) $orders_total ?></div></div></div>
        <div class="col-sm-6"><div class="panel p-3 text-center"><div class="text-muted small">Poin Rewards</div><div class="fs-3 price"><?= (int) $me->points ?></div></div></div>
      </div>
    </div>
  </div>
</div>
