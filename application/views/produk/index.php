<form method="get" action="<?= site_url('produk') ?>" class="nc-search" role="search">
  <label><i class="bi bi-search"></i><input type="search" name="q" placeholder="Cari rasa favoritmu..." value="<?= html_escape($filters['q']) ?>" aria-label="Cari rasa keripik"></label>
  <?php if ($filters['category_id']): ?><input type="hidden" name="kategori" value="<?= (int) $filters['category_id'] ?>"><?php endif; ?>
  <select name="urut" class="form-select" style="width:auto;height:50px;border:0;box-shadow:var(--shadow);border-radius:20px" onchange="this.form.submit()" aria-label="Urutkan">
    <?php foreach (array('terbaru' => 'Terbaru', 'termurah' => 'Termurah', 'termahal' => 'Termahal', 'nama' => 'A-Z') as $k => $v): ?>
      <option value="<?= $k ?>" <?= $sort == $k ? 'selected' : '' ?>><?= $v ?></option>
    <?php endforeach; ?>
  </select>
</form>
<?php $this->load->view('produk/_cats', array('categories' => $categories, 'cur_cat' => (int) $filters['category_id'])); ?>
<div class="nc-head"><h2>Menu keripik pisang</h2><span class="text-muted small"><?= (int) $total ?> rasa</span></div>
<?php if (empty($products)): ?>
  <div class="panel p-5 text-center text-muted"><i class="bi bi-search fs-1"></i><p class="mt-2 mb-0">Rasa tidak ditemukan. Coba kata kunci lain.</p></div>
<?php else: ?>
  <div class="nc-grid">
    <?php foreach ($products as $p): ?><div><?php $this->load->view('produk/_card', array('p' => $p)); ?></div><?php endforeach; ?>
  </div>
  <div class="mt-4"><?= $pagination ?></div>
<?php endif; ?>
