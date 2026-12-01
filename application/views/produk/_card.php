<?php $img = product_image($p->image); ?>
<article class="nc-card">
  <a href="<?= site_url('produk/detail/'.$p->id) ?>" class="pic">
    <?php if ($img): ?><img src="<?= $img ?>" alt="<?= html_escape($p->name) ?>" loading="lazy"><?php endif; ?>
    <?php if ($p->stock < 1): ?><span class="nc-tag out">Habis</span>
    <?php elseif ($p->stock <= 5): ?><span class="nc-tag low">Sisa <?= (int) $p->stock ?></span>
    <?php else: ?><span class="nc-tag"><?= html_escape($p->category_name ? $p->category_name : 'Umum') ?></span><?php endif; ?>
  </a>
  <a class="nm" href="<?= site_url('produk/detail/'.$p->id) ?>"><?= html_escape($p->name) ?></a>
  <p class="sub">100 g</p>
  <div class="row2">
    <span class="pr"><?= rupiah($p->price) ?></span>
    <?php if (empty($auth_is_staff)): ?>
    <?= form_open('keranjang/tambah/'.$p->id, array('class' => 'm-0')) ?>
      <input type="hidden" name="size" value="100G"><input type="hidden" name="qty" value="1">
      <button class="nc-add" <?= $p->stock < 1 ? 'disabled' : '' ?> aria-label="Tambah <?= html_escape($p->name) ?> ke keranjang"><i class="bi bi-plus-lg"></i></button>
    <?= form_close() ?>
    <?php endif; ?>
  </div>
</article>
