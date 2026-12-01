<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <div class="mb-2 flex items-center gap-2"><span class="rounded border border-[#e5252a]/40 bg-[#e5252a]/15 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide text-[#ff5a5f]">Overview</span><span class="text-[11px] text-slate-500">Panel Admin</span></div>
    <h1 class="text-2xl font-black tracking-tight text-white">Overview Toko</h1>
    <p class="mt-1 text-xs text-slate-500">Ringkasan penjualan, pesanan, dan stok toko pakaian pria.</p>
  </div>
  <div class="flex flex-wrap items-center gap-2"><a href="<?= site_url('admin/pesanan') ?>" class="inline-flex h-10 items-center justify-center gap-2 rounded-xl border border-[#282b32] bg-[#1a1c20] px-4 text-xs font-bold text-slate-300 transition hover:bg-[#22252b] hover:text-white">Kelola Pesanan</a><a href="<?= site_url('admin/produk/tambah') ?>" class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white shadow-glow transition hover:bg-[#d01e23]">+ Tambah Produk</a></div>
</div>
<?php
$max = 0; foreach ($monthly as $m) { $max = max($max, $m['value']); }
$cat_total = 0; foreach ($by_category as $c) { $cat_total += (float) $c->total; }
$cat_colors = array('#e5252a', '#ffb300', '#f97316', '#38bdf8', '#94a3b8');
$cards = array(
  array('Total Produk', number_format((int) $total_produk, 0, ',', '.'), 'Produk aktif di katalog', 'text-slate-100'),
  array('Pesanan Menunggu', (int) $stats->pending, 'Perlu dikonfirmasi', 'text-[#ffb300]'),
  array('Total Pesanan', number_format((int) $stats->total_orders, 0, ',', '.'), (int) $total_members.' member terdaftar', 'text-slate-100'),
  array('Omzet Bulan Ini', rupiah($stats->revenue_month), 'Tanpa pesanan batal', 'text-[#ff5a5f]'),
);
?>
<div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
  <?php foreach ($cards as $c): ?>
    <div class="rounded-2xl border border-[#282b32] bg-[#111317] p-5">
      <div class="text-[11px] font-bold uppercase tracking-wide text-slate-500"><?= $c[0] ?></div>
      <div class="mt-2 text-2xl font-black tracking-tight <?= $c[3] ?>"><?= $c[1] ?></div>
      <div class="mt-1 text-[11px] text-slate-500"><?= $c[2] ?></div>
    </div>
  <?php endforeach; ?>
</div>
<div class="mb-5 grid grid-cols-1 gap-4 xl:grid-cols-3">
  <section class="rounded-2xl border border-[#282b32] bg-[#111317] p-5 xl:col-span-2">
    <div class="mb-4 flex items-center justify-between"><div><h2 class="text-sm font-extrabold text-white">Analisis Penjualan</h2><p class="text-[11px] text-slate-500">Omzet 12 bulan terakhir</p></div><span class="text-[11px] text-slate-500">Maks <?= rupiah($max) ?></span></div>
    <div class="flex h-48 items-end gap-2">
      <?php foreach ($monthly as $i => $m): $h = $max > 0 ? max(3, (int) round($m['value'] / $max * 100)) : 3; $last = $i === count($monthly) - 1; ?>
        <div class="group flex h-full flex-1 flex-col items-center justify-end gap-2" title="<?= html_escape($m['label'].': '.rupiah($m['value'])) ?>">
          <div class="w-full rounded-t-md <?= $last ? 'bg-[#ffb300]' : 'bg-[#e5252a]/80 group-hover:bg-[#e5252a]' ?>" style="height: <?= $h ?>%"></div>
          <span class="text-[10px] text-slate-500"><?= html_escape($m['label']) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
  <section class="rounded-2xl border border-[#282b32] bg-[#111317] p-5">
    <h2 class="text-sm font-extrabold text-white">Penjualan per Kategori</h2>
    <p class="mb-4 text-[11px] text-slate-500">Kontribusi omzet</p>
    <?php if (empty($by_category)): ?><div class="py-8 text-center text-xs text-slate-500">Belum ada penjualan.</div><?php endif; ?>
    <div class="space-y-3">
      <?php foreach ($by_category as $i => $c): $pct = $cat_total > 0 ? round($c->total / $cat_total * 100) : 0; ?>
        <div>
          <div class="mb-1 flex justify-between text-[11px]"><span class="font-bold text-slate-300"><?= html_escape($c->name) ?></span><span class="text-slate-500"><?= $pct ?>%</span></div>
          <div class="h-2 rounded-full bg-[#1a1c20]"><div class="h-2 rounded-full" style="width: <?= $pct ?>%; background: <?= $cat_colors[$i % 5] ?>"></div></div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</div>
<div class="grid grid-cols-1 gap-4 xl:grid-cols-3">
  <section class="rounded-2xl border border-[#282b32] bg-[#111317] xl:col-span-2">
    <div class="flex items-center justify-between border-b border-[#282b32] px-5 py-4"><h2 class="text-sm font-extrabold text-white">Pesanan Terbaru</h2><a href="<?= site_url('admin/pesanan') ?>" class="text-[11px] font-bold text-[#ff5a5f] hover:underline">Lihat semua</a></div>
    <div class="overflow-x-auto"><table class="w-full text-left text-xs"><tbody class="divide-y divide-[#282b32]">
      <?php if (empty($recent)): ?><tr><td class="px-5 py-8 text-center text-slate-500">Belum ada pesanan.</td></tr><?php endif; ?>
      <?php foreach ($recent as $o): ?>
        <tr class="hover:bg-[#1a1c20]/60">
          <td class="px-5 py-3"><a class="font-extrabold text-slate-100 hover:text-[#ff5a5f]" href="<?= site_url('admin/pesanan/detail/'.$o->id) ?>"><?= html_escape($o->code) ?></a><div class="text-[11px] text-slate-500"><?= html_escape($o->customer_name) ?></div></td>
          <td class="px-5 py-3 text-right font-extrabold text-[#ffb300]"><?= rupiah($o->total) ?></td>
          <td class="px-5 py-3 text-right"><?= status_pill($o->status) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody></table></div>
  </section>
  <div class="space-y-4">
    <section class="rounded-2xl border border-[#282b32] bg-[#111317] p-5">
      <h2 class="mb-3 text-sm font-extrabold text-white">Stok Menipis (&le; 5)</h2>
      <?php if (empty($low_stock)): ?><div class="text-xs text-slate-500">Semua stok aman.</div><?php endif; ?>
      <div class="space-y-2">
        <?php foreach ($low_stock as $p): ?>
          <a href="<?= site_url('admin/produk/edit/'.$p->id) ?>" class="flex items-center justify-between rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 py-2 text-xs hover:border-[#e5252a]/50"><span class="truncate font-semibold text-slate-200"><?= html_escape($p->name) ?></span><span class="ml-2 rounded-md px-2 py-0.5 text-[10px] font-extrabold <?= $p->stock < 1 ? 'bg-[#e5252a]/15 text-[#ff5a5f]' : 'bg-[#ffb300]/15 text-[#ffb300]' ?>"><?= (int) $p->stock ?> pcs</span></a>
        <?php endforeach; ?>
      </div>
    </section>
    <section class="rounded-2xl border border-[#282b32] bg-[#111317] p-5">
      <h2 class="mb-3 text-sm font-extrabold text-white">Produk Terlaris</h2>
      <?php if (empty($top_products)): ?><div class="text-xs text-slate-500">Belum ada data.</div><?php endif; ?>
      <?php foreach ($top_products as $i => $t): ?>
        <div class="flex items-center gap-3 border-b border-[#282b32] py-2 last:border-0">
          <span class="grid h-6 w-6 place-items-center rounded-md bg-[#1a1c20] text-[10px] font-black text-slate-400"><?= $i + 1 ?></span>
          <div class="min-w-0 flex-1"><div class="truncate text-xs font-bold text-slate-200"><?= html_escape($t->name) ?></div><div class="text-[11px] text-slate-500"><?= (int) $t->qty ?> terjual</div></div>
          <div class="text-xs font-extrabold text-[#ffb300]"><?= rupiah($t->total) ?></div>
        </div>
      <?php endforeach; ?>
    </section>
  </div>
</div>
