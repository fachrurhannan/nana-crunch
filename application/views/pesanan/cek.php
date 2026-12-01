<div class="container" style="max-width:760px">
  <h3 class="section-title mb-4">Lacak Pesanan</h3>
  <?= validation_errors('<div class="alert alert-danger py-2">', '</div>') ?>
  <?php if (!empty($not_found)): ?><div class="alert alert-danger">Pesanan tidak ditemukan. Periksa kode pesanan dan nomor telepon.</div><?php endif; ?>
  <?= form_open('cek-pesanan', array('class' => 'panel p-4 mb-4')) ?>
    <div class="row g-3">
      <div class="col-md-6"><label class="form-label">Kode Pesanan</label><input type="text" name="code" class="form-control" placeholder="INV-250101-ABC123" value="<?= set_value('code') ?>" required></div>
      <div class="col-md-6"><label class="form-label">No. Telepon saat memesan</label><input type="text" name="phone" class="form-control" value="<?= set_value('phone') ?>" required></div>
    </div>
    <button class="btn btn-brand mt-3"><i class="bi bi-search"></i> Lacak</button>
  <?= form_close() ?>

  <?php if ($order): ?>
  <div class="panel p-4">
    <div class="d-flex justify-content-between align-items-center">
      <h5 class="brand-font mb-0"><?= html_escape($order->code) ?></h5><?= status_badge($order->status) ?>
    </div>
    <div class="text-muted small mb-3"><?= date('d M Y H:i', strtotime($order->created_at)) ?> &bull; a.n. <?= html_escape($order->customer_name) ?></div>
    <?php $this->load->view('pesanan/_tracker', array('order' => $order)); ?>
    <hr>
    <p class="mb-2"><i class="bi bi-bag-check text-brand"></i> <?= html_escape(order_type_label($order->order_type)) ?></p>
    <?php $this->load->view('pesanan/_summary', array('order' => $order, 'items' => $items)); ?>
  </div>
  <?php endif; ?>
</div>
