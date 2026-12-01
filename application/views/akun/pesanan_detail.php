<div class="container">
  <div class="row g-4">
    <aside class="col-lg-3"><?php $this->load->view('akun/_nav'); ?></aside>
    <div class="col-lg-9">
      <h3 class="section-title mb-4">Order Tracking</h3>
      <div class="panel p-4">
        <div class="d-flex justify-content-between align-items-center">
          <h5 class="brand-font mb-0"><?= html_escape($order->code) ?></h5><?= status_badge($order->status) ?>
        </div>
        <div class="text-muted small mb-3"><?= date('d M Y H:i', strtotime($order->created_at)) ?> &bull; <?= html_escape(order_type_label($order->order_type)) ?></div>
        <?php $this->load->view('pesanan/_tracker', array('order' => $order)); ?>
        <?php if ($order->address): ?><div class="mt-3 small"><i class="bi bi-geo-alt text-brand"></i> <?= nl2br(html_escape($order->address)) ?></div><?php endif; ?>
        <hr>
        <?php $this->load->view('pesanan/_summary', array('order' => $order, 'items' => $items)); ?>
        <div class="mt-3 small text-muted">Pembayaran: <?= html_escape(payment_label($order->payment_method)) ?><?php if ((int) $order->points_awarded > 0): ?> &bull; <span class="text-brand">+<?= (int) $order->points_awarded ?> poin</span><?php endif; ?></div>
      </div>
      <a href="<?= site_url('akun/pesanan') ?>" class="btn btn-link mt-2">&larr; Semua pesanan</a>
    </div>
  </div>
</div>
