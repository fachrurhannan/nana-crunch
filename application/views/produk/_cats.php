<?php $cimg = category_images(); $cur = isset($cur_cat) ? (int) $cur_cat : 0; ?>
<div class="nc-cats">
  <a href="<?= site_url('produk') ?>" class="nc-cat <?= $cur === 0 ? 'on' : '' ?>"><span class="ring"><i class="bi bi-grid-fill"></i></span>Semua</a>
  <?php foreach ($categories as $c): $ci = isset($cimg[(int) $c->id]) ? product_image($cimg[(int) $c->id]) : NULL; ?>
    <a href="<?= site_url('produk?kategori='.$c->id) ?>" class="nc-cat <?= $cur === (int) $c->id ? 'on' : '' ?>"><span class="ring"><?php if ($ci): ?><img src="<?= $ci ?>" alt=""><?php else: ?><i class="bi <?= html_escape($c->icon) ?>"></i><?php endif; ?></span><?= html_escape($c->name) ?></a>
  <?php endforeach; ?>
</div>
