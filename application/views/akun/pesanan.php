<div class="container">
  <div class="row g-4">
    <aside class="col-lg-3"><?php $this->load->view('akun/_nav'); ?></aside>
    <div class="col-lg-9">
      <h3 class="section-title mb-4">Pesanan Saya</h3>
      <?php if (empty($orders)): ?>
        <div class="panel p-5 text-center text-muted"><i class="bi bi-receipt fs-1"></i><p class="mt-2">Belum ada pesanan.</p><a href="<?= site_url('produk') ?>" class="btn btn-brand">Lihat Katalog</a></div>
      <?php else: ?>
        <div class="panel table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Kode</th><th>Tanggal</th><th>Jenis</th><th class="text-end">Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
              <?php foreach ($orders as $o): ?>
                <tr>
                  <td class="fw-semibold"><?= html_escape($o->code) ?></td>
                  <td class="small"><?= date('d M Y H:i', strtotime($o->created_at)) ?></td>
                  <td class="small"><?= html_escape(order_type_label($o->order_type)) ?></td>
                  <td class="text-end"><?= rupiah($o->total) ?></td>
                  <td><?= status_badge($o->status) ?></td>
                  <td class="text-end"><a class="btn btn-sm btn-outline-brand" href="<?= site_url('akun/pesanan/'.$o->code) ?>">Lacak</a></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <div class="mt-3"><?= $pagination ?></div>
      <?php endif; ?>
    </div>
  </div>
</div>
