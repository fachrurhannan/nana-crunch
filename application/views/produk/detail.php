<?php $img = product_image($product->image); $max = max(1, (int) $product->stock); ?>
<nav aria-label="breadcrumb"><ol class="breadcrumb small mb-3">
  <li class="breadcrumb-item"><a href="<?= site_url() ?>">Beranda</a></li>
  <li class="breadcrumb-item"><a href="<?= site_url('produk') ?>">Menu</a></li>
  <li class="breadcrumb-item active"><?= html_escape($product->name) ?></li>
</ol></nav>
<div class="row g-4">
  <div class="col-md-5"><div class="nc-detail-img"><?php if ($img): ?><img src="<?= $img ?>" alt="<?= html_escape($product->name) ?>"><?php endif; ?></div></div>
  <div class="col-md-7">
    <div class="panel p-4">
      <span class="nc-chip"><?= html_escape($product->category_name ? $product->category_name : 'Umum') ?></span>
      <h1 class="h2 mt-2"><?= html_escape($product->name) ?></h1>
      <div class="price fs-2 my-2"><?= rupiah($product->price) ?> <span class="fs-6 text-muted fw-normal">/ pack 100 g</span></div>
      <p class="mb-3">
        <?php if ($product->stock > 0): ?>
          <span class="badge rounded-pill" style="background:#e6f3dd;color:#2f5f2b"><i class="bi bi-check-circle"></i> Tersedia</span> <span class="text-muted small ms-1">Stok <?= (int) $product->stock ?> pack</span>
        <?php else: ?>
          <span class="badge rounded-pill bg-dark">Stok habis</span>
        <?php endif; ?>
      </p>
      <?php if (!empty($auth_is_staff)): ?>
        <div class="alert alert-info mb-0">Anda masuk sebagai admin/staf. Pemesanan hanya untuk akun pelanggan.</div>
      <?php elseif ($product->stock > 0): ?>
        <?= form_open('keranjang/tambah/'.$product->id) ?>
          <input type="hidden" name="size" value="100G">
          <label class="form-label" for="qty">Jumlah pack</label>
          <div class="d-flex gap-2 align-items-center flex-wrap">
            <input type="number" name="qty" id="qty" class="form-control qty-input" value="1" min="1" max="<?= $max ?>">
            <button class="btn btn-brand btn-lg flex-grow-1"><i class="bi bi-bag-plus"></i> Tambah ke keranjang</button>
          </div>
        <?= form_close() ?>
      <?php endif; ?>
      <a target="_blank" rel="noopener" class="btn btn-outline-success mt-3" href="https://wa.me/<?= html_escape(site('wa')) ?>?text=<?= rawurlencode('Halo Nana Crunch, saya ingin tanya produk: '.$product->name) ?>"><i class="bi bi-whatsapp"></i> Tanya via WhatsApp</a>
      <hr style="border-color:var(--line)">
      <h2 class="h6">Deskripsi</h2>
      <p class="mb-0"><?= nl2br(html_escape($product->description ? $product->description : 'Belum ada deskripsi.')) ?></p>
    </div>
  </div>
</div>
<?php if (!empty($related)): ?>
  <div class="nc-head mt-4"><h2>Rasa lainnya</h2><a href="<?= site_url('produk?kategori='.$product->category_id) ?>">Lihat semua <i class="bi bi-arrow-right"></i></a></div>
  <div class="nc-grid">
    <?php foreach ($related as $p): ?><div><?php $this->load->view('produk/_card', array('p' => $p)); ?></div><?php endforeach; ?>
  </div>
<?php endif; ?>
