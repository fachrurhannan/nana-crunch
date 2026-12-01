<?php $p = $product; $img = $p ? product_image($p->image) : NULL; ?>
<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <div class="mb-2 flex items-center gap-2"><span class="rounded border border-[#e5252a]/40 bg-[#e5252a]/15 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide text-[#ff5a5f]">Katalog Utama</span><span class="text-[11px] text-slate-500">Panel Admin</span></div>
    <h1 class="text-2xl font-black tracking-tight text-white"><?= $p ? 'Edit Produk' : 'Tambah Produk' ?></h1>
    <p class="mt-1 text-xs text-slate-500">Isi data produk dan stok per ukuran.</p>
  </div>
  <div class="flex flex-wrap items-center gap-2"><a href="<?= site_url('admin/produk') ?>" class="inline-flex h-10 items-center justify-center gap-2 rounded-xl border border-[#282b32] bg-[#1a1c20] px-4 text-xs font-bold text-slate-300 transition hover:bg-[#22252b] hover:text-white">&larr; Kembali</a></div>
</div>
<?php $__errs = validation_errors('<div>', '</div>'); if ($__errs !== '' || !empty($upload_error) || !empty($pw_error)): ?>
<div class="mb-4 rounded-xl border border-[#e5252a]/40 bg-[#e5252a]/10 px-4 py-3 text-xs font-semibold text-[#ff8a8e]"><?= $__errs ?><?= !empty($upload_error) ? html_escape($upload_error) : '' ?><?= !empty($pw_error) ? html_escape($pw_error) : '' ?></div>
<?php endif; ?>
<div class="rounded-2xl border border-[#282b32] bg-[#111317] p-6">
  <?= form_open_multipart($p ? 'admin/produk/edit/'.$p->id : 'admin/produk/tambah') ?>
  <div class="grid gap-4 md:grid-cols-3">
    <div class="md:col-span-2"><label class="mb-1.5 block text-[11px] font-bold uppercase tracking-wide text-slate-500">Nama Produk *</label><input type="text" name="name" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none transition placeholder:text-slate-600 focus:border-[#e5252a]/70 focus:ring-2 focus:ring-[#e5252a]/10" value="<?= set_value('name', $p ? $p->name : '') ?>" required></div>
    <div><label class="mb-1.5 block text-[11px] font-bold uppercase tracking-wide text-slate-500">Satuan *</label><input type="text" name="unit" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none transition placeholder:text-slate-600 focus:border-[#e5252a]/70 focus:ring-2 focus:ring-[#e5252a]/10" placeholder="pcs / set" value="<?= set_value('unit', $p ? $p->unit : 'pcs') ?>" required></div>
    <div class="md:col-span-2">
      <label class="mb-1.5 block text-[11px] font-bold uppercase tracking-wide text-slate-500">Kategori *</label>
      <select name="category_id" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none transition placeholder:text-slate-600 focus:border-[#e5252a]/70 focus:ring-2 focus:ring-[#e5252a]/10" required>
        <option value="">- pilih -</option>
        <?php foreach ($categories as $c): ?><option value="<?= $c->id ?>" <?= set_select('category_id', $c->id, $p && $p->category_id == $c->id) ?>><?= html_escape($c->name) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div><label class="mb-1.5 block text-[11px] font-bold uppercase tracking-wide text-slate-500">Harga per satuan (Rp) *</label><input type="number" min="0" name="price" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none transition placeholder:text-slate-600 focus:border-[#e5252a]/70 focus:ring-2 focus:ring-[#e5252a]/10" value="<?= set_value('price', $p ? (int) $p->price : '') ?>" required></div>
    <div class="md:col-span-3">
      <?php $posted_sizes = $this->input->post('sizes'); $sz_now = isset($sizes) && is_array($sizes) ? $sizes : array(); ?>
      <label class="mb-1.5 block text-[11px] font-bold uppercase tracking-wide text-slate-500">Stok per ukuran *</label>
      <div class="grid grid-cols-3 gap-2 sm:grid-cols-4 lg:grid-cols-6">
        <?php foreach (size_list() as $sz): $v = (is_array($posted_sizes) && isset($posted_sizes[$sz])) ? max(0, (int) $posted_sizes[$sz]) : (isset($sz_now[$sz]) ? (int) $sz_now[$sz] : 0); ?>
          <div class="flex overflow-hidden rounded-lg border border-[#282b32] bg-[#0c0e12] focus-within:border-[#e5252a]/70">
            <span class="grid w-12 place-items-center bg-[#1a1c20] text-[11px] font-black text-slate-300"><?= $sz ?></span>
            <input type="number" min="0" name="sizes[<?= $sz ?>]" class="h-10 w-full bg-transparent px-2 text-xs text-slate-100 outline-none" value="<?= $v ?>">
          </div>
        <?php endforeach; ?>
      </div>
      <p class="mt-2 text-[11px] text-slate-500">Isi 0 untuk ukuran yang tidak dijual atau sedang habis. Total stok dihitung otomatis.</p>
    </div>
    <div class="md:col-span-3"><label class="mb-1.5 block text-[11px] font-bold uppercase tracking-wide text-slate-500">Deskripsi</label><textarea name="description" rows="4" class="w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 py-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70"><?= set_value('description', $p ? $p->description : '') ?></textarea></div>
    <div class="md:col-span-2">
      <label class="mb-1.5 block text-[11px] font-bold uppercase tracking-wide text-slate-500">Gambar (JPG/PNG/WEBP, maks 2 MB)</label>
      <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="block w-full text-xs text-slate-400 file:mr-3 file:rounded-lg file:border-0 file:bg-[#1a1c20] file:px-3 file:py-2 file:text-xs file:font-bold file:text-slate-200 hover:file:bg-[#22252b]">
      <?php if ($img): ?><img src="<?= $img ?>" class="mt-3 h-24 rounded-lg border border-[#282b32]" alt=""><p class="mt-1 text-[11px] text-slate-500">Pilih file baru untuk mengganti gambar.</p><?php endif; ?>
    </div>
    <div class="flex items-end">
      <?php $checked = $this->input->method() === 'post' ? (bool) $this->input->post('is_active') : ($p ? (bool) $p->is_active : TRUE); ?>
      <label class="flex cursor-pointer items-center gap-3 text-xs font-bold text-slate-300"><input type="checkbox" name="is_active" value="1" <?= $checked ? 'checked' : '' ?> class="h-4 w-4 accent-[#e5252a]"> Tampilkan di katalog</label>
    </div>
  </div>
  <div class="mt-6 flex gap-2"><button class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white shadow-glow transition hover:bg-[#d01e23]">Simpan Produk</button><a href="<?= site_url('admin/produk') ?>" class="inline-flex h-10 items-center justify-center gap-2 rounded-xl border border-[#282b32] bg-[#1a1c20] px-4 text-xs font-bold text-slate-300 transition hover:bg-[#22252b] hover:text-white">Batal</a></div>
  <?= form_close() ?>
</div>
