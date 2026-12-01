<div class="container">
  <h3 class="section-title mb-4">Your Order</h3>
  <?php if (empty($cart['items'])): ?>
    <div class="panel p-5 text-center">
      <i class="bi bi-bag-x fs-1 text-muted"></i>
      <p class="mt-2">Keranjang Anda masih kosong.</p>
      <a href="<?= site_url('produk') ?>" class="btn btn-brand">Lihat Katalog</a>
    </div>
  <?php else: ?>
  <div class="row g-4">
    <div class="col-lg-8">
      <?= form_open('keranjang/ubah') ?>
      <div class="panel table-responsive">
        <table class="table align-middle mb-0">
          <thead class="table-light"><tr><th>Produk</th><th class="text-center">Kemasan</th><th class="text-end">Harga</th><th style="width:110px">Jumlah</th><th class="text-end">Subtotal</th><th></th></tr></thead>
          <tbody>
          <?php foreach ($cart['items'] as $it): $p = $it->product; $img = product_image($p->image); ?>
            <tr>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <?php if ($img): ?><img class="thumb-sm" src="<?= $img ?>" alt=""><?php else: ?><div class="thumb-sm d-flex align-items-center justify-content-center text-brand"><i class="bi bi-bag"></i></div><?php endif; ?>
                  <a class="text-decoration-none fw-semibold" href="<?= site_url('produk/detail/'.$p->id) ?>"><?= html_escape($p->name) ?></a>
                </div>
              </td>
              <td class="text-center"><span class="badge bg-secondary"><?= html_escape(strtolower($it->size)) ?></span></td>
              <td class="text-end"><?= rupiah($p->price) ?></td>
              <td><input type="number" class="form-control form-control-sm" name="qty[<?= html_escape($it->key) ?>]" value="<?= (int) $it->qty ?>" min="0" max="<?= (int) $it->size_stock ?>"></td>
              <td class="text-end fw-semibold"><?= rupiah($it->subtotal) ?></td>
              <td class="text-end">
                <button class="btn btn-sm btn-outline-danger" type="submit" formaction="<?= site_url('keranjang/hapus/'.rawurlencode($it->key)) ?>" title="Hapus"><i class="bi bi-trash"></i></button>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="d-flex flex-wrap gap-2 mt-3">
        <a href="<?= site_url('produk') ?>" class="btn btn-outline-light"><i class="bi bi-arrow-left"></i> Tambah Produk</a>
        <button class="btn btn-outline-brand"><i class="bi bi-arrow-repeat"></i> Perbarui Jumlah</button>
        <button class="btn btn-outline-danger ms-auto" type="submit" formaction="<?= site_url('keranjang/kosongkan') ?>" onclick="return confirm('Kosongkan pesanan?')">Kosongkan</button>
      </div>
      <?= form_close() ?>
    </div>
    <div class="col-lg-4">
      <div class="panel p-4">
        <h5 class="brand-font">Ringkasan Pesanan</h5>
        <div class="d-flex justify-content-between mt-3"><span>Subtotal</span><span><?= rupiah($cart['total']) ?></span></div>
        <div class="d-flex justify-content-between"><span>Biaya layanan</span><span><?= rupiah(site('base_fee')) ?></span></div>
        <?php if (!empty($discount)): ?>
          <div class="d-flex justify-content-between text-success"><span>Diskon pesanan pertama</span><span>- <?= rupiah($discount) ?></span></div>
        <?php endif; ?>
        <hr>
        <div class="d-flex justify-content-between mb-3"><span class="fw-bold">Estimasi Total</span><span class="price fs-4"><?= rupiah($cart['total'] + site('base_fee') - $discount) ?></span></div>
        <?php if (empty($auth_user_id) && (int) site('first_discount') > 0): ?>
          <div class="alert alert-warning py-2 small"><i class="bi bi-gem"></i> <a href="<?= site_url('daftar') ?>">Daftar</a> atau <a href="<?= site_url('login') ?>">masuk</a> untuk diskon <?= (int) site('first_discount') ?>% pesanan pertama dan poin rewards.</div>
        <?php endif; ?>
        <div class="small text-muted mb-3">Ongkir (jika diantar) dihitung saat checkout.</div>
        <a href="<?= site_url('checkout') ?>" class="btn btn-brand w-100 btn-lg">Lanjut ke Checkout <i class="bi bi-arrow-right"></i></a>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>
