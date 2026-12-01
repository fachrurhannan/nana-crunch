<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <div class="mb-2 flex items-center gap-2"><span class="rounded border border-[#e5252a]/40 bg-[#e5252a]/15 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide text-[#ff5a5f]">Katalog Utama</span><span class="text-[11px] text-slate-500">Panel Admin</span></div>
    <h1 class="text-2xl font-black tracking-tight text-white">Produk</h1>
    <p class="mt-1 text-xs text-slate-500">Kelola katalog pakaian, harga, dan stok per ukuran.</p>
  </div>
  <div class="flex flex-wrap items-center gap-2"><a href="<?= site_url('admin/produk/tambah') ?>" class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white shadow-glow transition hover:bg-[#d01e23]">+ Tambah Produk</a></div>
</div>
<form method="get" action="<?= site_url('admin/produk') ?>" class="mb-4 flex flex-wrap gap-2">
  <input type="search" name="q" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none transition placeholder:text-slate-600 focus:border-[#e5252a]/70 focus:ring-2 focus:ring-[#e5252a]/10 max-w-xs" placeholder="Cari nama produk..." value="<?= html_escape($filters['q']) ?>">
  <select name="kategori" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none transition placeholder:text-slate-600 focus:border-[#e5252a]/70 focus:ring-2 focus:ring-[#e5252a]/10 max-w-[220px]">
    <option value="">Semua kategori</option>
    <?php foreach ($categories as $c): ?><option value="<?= $c->id ?>" <?= $filters['category_id'] == $c->id ? 'selected' : '' ?>><?= html_escape($c->name) ?></option><?php endforeach; ?>
  </select>
  <button class="inline-flex h-10 items-center justify-center gap-2 rounded-xl border border-[#282b32] bg-[#1a1c20] px-4 text-xs font-bold text-slate-300 transition hover:bg-[#22252b] hover:text-white">Cari</button>
</form>
<div class="rounded-2xl border border-[#282b32] bg-[#111317] overflow-hidden">
  <div class="overflow-x-auto"><table class="w-full text-left text-xs">
    <thead class="border-b border-[#282b32] bg-[#0c0e12]/60"><tr><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Produk</th><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Kategori</th><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500 text-right">Harga Jual</th><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500 text-center">Total Stok</th><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Status</th><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500"></th></tr></thead>
    <tbody class="divide-y divide-[#282b32]">
    <?php if (empty($products)): ?><tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">Belum ada produk.</td></tr><?php endif; ?>
    <?php foreach ($products as $p): $img = product_image($p->image); $own = isset($sizes[$p->id]) ? $sizes[$p->id] : array(); $avail = array(); foreach ($own as $sz => $st) { if ($st > 0) { $avail[] = $sz; } } ?>
      <tr class="hover:bg-[#1a1c20]/60">
        <td class="px-4 py-3"><div class="flex items-center gap-3">
          <?php if ($img): ?><img class="h-11 w-11 rounded-lg border border-[#282b32] object-cover" src="<?= $img ?>" alt=""><?php else: ?><div class="grid h-11 w-11 place-items-center rounded-lg border border-[#282b32] bg-[#1a1c20] text-slate-600">&#9633;</div><?php endif; ?>
          <div class="min-w-0"><div class="truncate font-extrabold text-slate-100"><?= html_escape($p->name) ?></div><div class="text-[11px] text-slate-500"><?= $avail ? 'Ukuran: '.html_escape(implode(', ', $avail)) : 'Semua ukuran habis' ?></div></div>
        </div></td>
        <td class="px-4 py-3 text-slate-300"><?= html_escape($p->category_name ?: '-') ?></td>
        <td class="px-4 py-3 text-right"><?= form_open('admin/produk/harga/'.$p->id, array('class' => 'm-0 inline-flex items-center justify-end gap-1.5')) ?><span class="text-slate-500">Rp</span><input type="number" name="price" min="1" step="100" value="<?= (int) $p->price ?>" required aria-label="Harga <?= html_escape($p->name) ?>" class="h-8 w-24 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-right text-xs font-extrabold text-[#ffb300] outline-none focus:border-[#ffb300]/70"><button class="h-8 rounded-lg border border-[#282b32] bg-[#1a1c20] px-2 text-[11px] font-bold text-slate-300 hover:text-white">Simpan</button><?= form_close() ?></td>
        <td class="px-4 py-3 text-center"><span class="rounded-md px-2 py-0.5 text-[10px] font-extrabold <?= $p->stock < 1 ? 'bg-[#e5252a]/15 text-[#ff5a5f]' : ($p->stock <= 5 ? 'bg-[#ffb300]/15 text-[#ffb300]' : 'bg-emerald-500/15 text-emerald-400') ?>"><?= (int) $p->stock ?> pcs</span></td>
        <td class="px-4 py-3"><?= $p->is_active ? '<span class="rounded-md bg-emerald-500/15 px-2 py-0.5 text-[10px] font-extrabold uppercase text-emerald-400">Aktif</span>' : '<span class="rounded-md bg-slate-500/15 px-2 py-0.5 text-[10px] font-extrabold uppercase text-slate-400">Nonaktif</span>' ?></td>
        <td class="px-4 py-3"><div class="flex justify-end gap-2">
          <a href="<?= site_url('admin/produk/edit/'.$p->id) ?>" class="inline-flex h-10 items-center justify-center gap-2 rounded-xl border border-[#282b32] bg-[#1a1c20] px-4 text-xs font-bold text-slate-300 transition hover:bg-[#22252b] hover:text-white !h-8 !px-3">Edit</a>
          <?= form_open('admin/produk/hapus/'.$p->id, array('onsubmit' => "return confirm('Hapus produk ini?')")) ?><button class="inline-flex h-8 items-center rounded-xl border border-[#e5252a]/40 px-3 text-xs font-bold text-[#ff5a5f] hover:bg-[#e5252a]/10">Hapus</button><?= form_close() ?>
        </div></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</div>
<div class="mt-4 flex justify-center"><?= $pagination ?></div>
