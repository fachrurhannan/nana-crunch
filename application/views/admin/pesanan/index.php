<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <div class="mb-2 flex items-center gap-2"><span class="rounded border border-[#e5252a]/40 bg-[#e5252a]/15 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide text-[#ff5a5f]">Pesanan Online</span><span class="text-[11px] text-slate-500">Panel Admin</span></div>
    <h1 class="text-2xl font-black tracking-tight text-white">Pesanan</h1>
    <p class="mt-1 text-xs text-slate-500">Pantau dan proses pesanan dari website dan kasir.</p>
  </div>
  <div class="flex flex-wrap items-center gap-2"></div>
</div>
<form method="get" action="<?= site_url('admin/pesanan') ?>" class="mb-4 flex flex-wrap gap-2">
  <input type="search" name="q" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none transition placeholder:text-slate-600 focus:border-[#e5252a]/70 focus:ring-2 focus:ring-[#e5252a]/10 max-w-xs" placeholder="Kode / nama / telepon" value="<?= html_escape($q) ?>">
  <select name="status" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none transition placeholder:text-slate-600 focus:border-[#e5252a]/70 focus:ring-2 focus:ring-[#e5252a]/10 max-w-[200px]">
    <option value="">Semua status</option>
    <?php foreach (array('pending', 'diproses', 'selesai', 'batal') as $s): $l = status_label($s); ?><option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= $l[0] ?></option><?php endforeach; ?>
  </select>
  <button class="inline-flex h-10 items-center justify-center gap-2 rounded-xl border border-[#282b32] bg-[#1a1c20] px-4 text-xs font-bold text-slate-300 transition hover:bg-[#22252b] hover:text-white">Filter</button>
</form>
<div class="rounded-2xl border border-[#282b32] bg-[#111317] overflow-hidden"><div class="overflow-x-auto"><table class="w-full text-left text-xs">
  <thead class="border-b border-[#282b32] bg-[#0c0e12]/60"><tr><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">No. Pesanan</th><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Pelanggan</th><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Jenis</th><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Tanggal</th><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500 text-right">Total</th><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Status</th><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500"></th></tr></thead>
  <tbody class="divide-y divide-[#282b32]">
  <?php if (empty($orders)): ?><tr><td colspan="7" class="px-4 py-10 text-center text-slate-500">Tidak ada pesanan.</td></tr><?php endif; ?>
  <?php foreach ($orders as $o): ?>
    <tr class="hover:bg-[#1a1c20]/60">
      <td class="px-4 py-3 font-extrabold text-slate-100"><?= html_escape($o->code) ?></td>
      <td class="px-4 py-3"><div class="font-bold text-slate-200"><?= html_escape($o->customer_name) ?></div><div class="text-[11px] text-slate-500"><?= html_escape($o->phone) ?></div></td>
      <td class="px-4 py-3 text-slate-300"><?= html_escape(order_type_label($o->order_type)) ?></td>
      <td class="px-4 py-3 text-slate-400"><?= date('d M Y H:i', strtotime($o->created_at)) ?></td>
      <td class="px-4 py-3 text-right font-extrabold text-[#ffb300]"><?= rupiah($o->total) ?></td>
      <td class="px-4 py-3"><?= status_pill($o->status) ?></td>
      <td class="px-4 py-3 text-right"><a href="<?= site_url('admin/pesanan/detail/'.$o->id) ?>" class="inline-flex h-10 items-center justify-center gap-2 rounded-xl border border-[#282b32] bg-[#1a1c20] px-4 text-xs font-bold text-slate-300 transition hover:bg-[#22252b] hover:text-white !h-8 !px-3">Detail</a></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div></div>
<div class="mt-4 flex justify-center"><?= $pagination ?></div>
