<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <div class="mb-2 flex items-center gap-2"><span class="rounded border border-[#e5252a]/40 bg-[#e5252a]/15 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide text-[#ff5a5f]">Detail Pesanan</span><span class="text-[11px] text-slate-500">Panel Admin</span></div>
    <h1 class="text-2xl font-black tracking-tight text-white"><?= html_escape($order->code) ?></h1>
    <p class="mt-1 text-xs text-slate-500"><?= date('d M Y H:i', strtotime($order->created_at)) ?> &bull; <?= html_escape(order_type_label($order->order_type)) ?></p>
  </div>
  <div class="flex flex-wrap items-center gap-2"><a href="<?= site_url('admin/pesanan') ?>" class="inline-flex h-10 items-center justify-center gap-2 rounded-xl border border-[#282b32] bg-[#1a1c20] px-4 text-xs font-bold text-slate-300 transition hover:bg-[#22252b] hover:text-white">&larr; Kembali</a></div>
</div>
<div class="grid gap-4 lg:grid-cols-3">
  <section class="rounded-2xl border border-[#282b32] bg-[#111317] overflow-hidden lg:col-span-2">
    <div class="flex items-center justify-between border-b border-[#282b32] px-5 py-4"><h2 class="text-sm font-extrabold text-white">Item Pesanan</h2><?= status_pill($order->status) ?></div>
    <table class="w-full text-left text-xs">
      <thead class="bg-[#0c0e12]/60"><tr><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Produk</th><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500 text-right">Harga</th><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500 text-right">Qty</th><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500 text-right">Subtotal</th></tr></thead>
      <tbody class="divide-y divide-[#282b32]">
      <?php foreach ($items as $it): ?>
        <tr><td class="px-4 py-3 font-bold text-slate-200"><?= html_escape(item_label($it)) ?></td><td class="px-4 py-3 text-right text-slate-400"><?= rupiah($it->price) ?></td><td class="px-4 py-3 text-right text-slate-300"><?= (int) $it->qty ?></td><td class="px-4 py-3 text-right font-extrabold text-slate-100"><?= rupiah($it->subtotal) ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <div class="space-y-1.5 border-t border-[#282b32] px-5 py-4 text-xs">
      <div class="flex justify-between text-slate-400"><span>Biaya layanan</span><span><?= rupiah($order->base_fee) ?></span></div>
      <?php if ($order->delivery_fee > 0): ?><div class="flex justify-between text-slate-400"><span>Ongkir</span><span><?= rupiah($order->delivery_fee) ?></span></div><?php endif; ?>
      <?php if ($order->discount > 0): ?><div class="flex justify-between text-emerald-400"><span>Diskon pesanan pertama</span><span>- <?= rupiah($order->discount) ?></span></div><?php endif; ?>
      <div class="flex justify-between pt-2 text-base font-black text-white"><span>Total</span><span class="text-[#ffb300]"><?= rupiah($order->total) ?></span></div>
    </div>
  </section>
  <div class="space-y-4">
    <section class="rounded-2xl border border-[#282b32] bg-[#111317] p-5 text-xs">
      <h2 class="mb-3 text-sm font-extrabold text-white">Pelanggan</h2>
      <div class="flex items-center gap-2 font-bold text-slate-100"><?= html_escape($order->customer_name) ?> <?= $order->user_id ? '<span class="rounded-md bg-[#ffb300]/15 px-2 py-0.5 text-[10px] font-extrabold uppercase text-[#ffb300]">Member</span>' : '<span class="rounded-md bg-slate-500/15 px-2 py-0.5 text-[10px] font-extrabold uppercase text-slate-400">Tamu</span>' ?></div>
      <a class="mt-1 inline-block font-semibold text-emerald-400 hover:underline" href="https://wa.me/<?= html_escape(preg_replace('/^0/', '62', preg_replace('/\D/', '', $order->phone))) ?>" target="_blank" rel="noopener">WhatsApp: <?= html_escape($order->phone) ?></a>
      <?php if ($order->address): ?><div class="mt-3 text-[10px] font-bold uppercase text-slate-500">Alamat</div><div class="text-slate-300"><?= nl2br(html_escape($order->address)) ?></div><?php endif; ?>
      <?php if ($order->notes): ?><div class="mt-3 text-[10px] font-bold uppercase text-slate-500">Catatan</div><div class="text-slate-300"><?= nl2br(html_escape($order->notes)) ?></div><?php endif; ?>
      <div class="mt-3 text-[10px] font-bold uppercase text-slate-500">Pembayaran</div><div class="text-slate-300"><?= html_escape(strtoupper($order->payment_method)) ?></div>
    </section>
    <section class="rounded-2xl border border-[#282b32] bg-[#111317] p-5">
      <h2 class="mb-3 text-sm font-extrabold text-white">Ubah Status</h2>
      <?php if ($order->status === 'batal'): ?>
        <p class="text-xs text-slate-500">Pesanan dibatalkan, status tidak dapat diubah.</p>
      <?php else: ?>
        <?= form_open('admin/pesanan/status/'.$order->id, array('class' => 'space-y-3')) ?>
          <select name="status" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none transition placeholder:text-slate-600 focus:border-[#e5252a]/70 focus:ring-2 focus:ring-[#e5252a]/10">
            <?php foreach ($statuses as $s): $l = status_label($s); ?><option value="<?= $s ?>" <?= $order->status === $s ? 'selected' : '' ?>><?= $l[0] ?></option><?php endforeach; ?>
          </select>
          <button class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white shadow-glow transition hover:bg-[#d01e23] w-full" onclick="return this.form.status.value !== 'batal' || confirm('Batalkan pesanan? Stok akan dikembalikan.')">Simpan Status</button>
        <?= form_close() ?>
      <?php endif; ?>
    </section>
    <?php $this->load->view('admin/pesanan/_struk'); ?>
  </div>
</div>
