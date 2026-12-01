<?php
$active = 'promo';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$tier = $detail ? member_tier($detail->points) : NULL;
$tier_label = function ($points) {
    $points = (int) $points;
    if ($points >= 300) return array('VIP Emas', 'bg-[#ffb300]/15 text-[#ffb300]');
    if ($points >= 100) return array('Silver', 'bg-slate-400/15 text-slate-300');
    return array('Regular', 'bg-[#282b32] text-slate-400');
};
$promo_value = function ($row) {
    return $row->type === 'percent' ? (int) $row->value.'%' : rupiah($row->value);
};
?>
<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Direktori Pelanggan & Promo</h1>
    <p class="mt-1 text-xs text-slate-500">Tier loyalitas, preferensi pelanggan, dan penawaran aktif.</p>
  </div>
  <form method="get" action="<?= site_url('pelanggan') ?>" class="w-full sm:w-[380px]">
    <input name="q" value="<?= html_escape($q) ?>" placeholder="Cari nama / HP / username" class="w-full rounded-md border border-[#282b32] bg-[#1a1c20] px-3 py-2.5 text-sm text-slate-100 outline-none placeholder:text-slate-600 focus:border-[#e5252a]/70">
  </form>
</div>

<?php if ($flash): ?>
  <div class="mb-4 rounded-lg border border-[#10b981]/40 bg-[#10b981]/10 px-4 py-3 text-sm text-emerald-300"><?= html_escape($flash) ?></div>
<?php endif; ?>

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
  <div class="rounded-xl border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Total Member</div>
    <div class="mt-2 text-2xl font-black text-slate-100"><?= (int) $stats->total ?></div>
  </div>
  <div class="rounded-xl border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Member Aktif</div>
    <div class="mt-2 text-2xl font-black text-[#10b981]"><?= (int) $stats->active ?></div>
  </div>
  <div class="rounded-xl border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Saldo Poin</div>
    <div class="mt-2 text-2xl font-black text-[#ffb300]"><?= number_format((int) $stats->points, 0, ',', '.') ?></div>
  </div>
  <div class="rounded-xl border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Transaksi Member</div>
    <div class="mt-2 text-2xl font-black text-slate-100"><?= (int) $stats->transactions ?></div>
  </div>
</div>

<div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1.6fr)_minmax(360px,1fr)]">
  <section class="overflow-hidden rounded-xl border border-[#282b32] bg-[#1a1c20] shadow-panel">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Daftar Member</h2>
    </div>
    <div class="max-h-[70vh] overflow-y-auto">
      <table class="w-full text-left text-sm">
        <thead class="sticky top-0 z-10 bg-[#111317] text-[10px] font-black uppercase tracking-wider text-slate-500">
          <tr><th class="px-5 py-3">Member</th><th class="px-5 py-3">Tier</th><th class="px-5 py-3 text-right">Poin</th><th class="px-5 py-3 text-center">Status</th></tr>
        </thead>
        <tbody class="divide-y divide-[#282b32]">
          <?php if (empty($members)): ?>
            <tr><td colspan="4" class="px-5 py-10 text-center text-slate-500">Member tidak ditemukan.</td></tr>
          <?php else: ?>
            <?php foreach ($members as $m): ?>
              <?php $tier_badge = $tier_label($m->points); $selected = $detail && (int) $detail->id === (int) $m->id; ?>
              <tr class="cursor-pointer transition hover:bg-[#22252b] <?= $selected ? 'bg-[#e5252a]/5' : '' ?>" onclick="window.location.href='<?= site_url('pelanggan?detail='.(int) $m->id) ?>'">
                <td class="px-5 py-3">
                  <div class="flex items-center gap-3">
                    <div class="grid h-9 w-9 place-items-center rounded-full bg-[#22252b] text-xs font-black text-[#ffb300]"><?= html_escape(strtoupper(substr($m->name, 0, 1))) ?></div>
                    <div>
                      <div class="font-bold text-slate-100"><?= html_escape($m->name) ?></div>
                      <div class="text-[11px] text-slate-500">@<?= html_escape($m->username) ?> &middot; <?= html_escape($m->phone) ?></div>
                    </div>
                  </div>
                </td>
                <td class="px-5 py-3"><span class="rounded-md px-2 py-1 text-[10px] font-black <?= $tier_badge[1] ?>"><?= html_escape($tier_badge[0]) ?></span></td>
                <td class="px-5 py-3 text-right font-black text-[#ffb300]"><?= number_format((int) $m->points, 0, ',', '.') ?></td>
                <td class="px-5 py-3 text-center"><span class="rounded-md px-2 py-1 text-[10px] font-black <?= (int) $m->is_active === 1 ? 'bg-[#10b981]/15 text-[#10b981]' : 'bg-[#ef4444]/15 text-[#ef4444]' ?>"><?= (int) $m->is_active === 1 ? 'AKTIF' : 'NONAKTIF' ?></span></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>

  <div class="space-y-5">
    <section class="rounded-xl border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
      <div class="mb-4 flex items-center justify-between">
        <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Promo Aktif</h2>
        <span class="flex items-center gap-1.5 text-[10px] font-bold text-[#10b981]"><span class="h-1.5 w-1.5 rounded-full bg-[#10b981]"></span>LIVE</span>
      </div>
      <div class="space-y-3">
        <?php if (empty($promos)): ?>
          <p class="text-sm text-slate-500">Belum ada promo aktif.</p>
        <?php else: ?>
          <?php foreach ($promos as $promo): ?>
            <div class="rounded-lg border border-[#282b32] bg-[#111317] p-4">
              <div class="flex items-center justify-between gap-3">
                <div>
                  <div class="font-mono text-xs font-bold text-[#ffb300]"><?= html_escape($promo->code) ?></div>
                  <div class="mt-0.5 text-sm font-bold text-slate-100"><?= html_escape($promo->name) ?></div>
                </div>
                <div class="text-right">
                  <div class="text-lg font-black text-[#10b981]"><?= $promo_value($promo) ?></div>
                  <label class="mt-1 flex items-center justify-end gap-1.5 text-[10px] text-slate-500">
                    <input type="checkbox" checked disabled class="h-3.5 w-3.5 accent-[#10b981]"> Aktif
                  </label>
                </div>
              </div>
              <div class="mt-3 flex justify-between text-[11px] text-slate-500"><span>Min. <?= rupiah($promo->min_transaction) ?></span><span>Kuota <?= (int) $promo->used ?>/<?= (int) $promo->quota ?></span></div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </section>

    <?php if ($detail): ?>
      <?php $detail_tier = $tier_label($detail->points); ?>
      <section class="rounded-xl border border-[#ffb300]/30 bg-gradient-to-br from-[#1a1c20] to-[#211d13] p-5 shadow-panel">
        <div class="flex items-start justify-between gap-3">
          <div>
            <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Profil Pelanggan</div>
            <div class="mt-1 text-lg font-black text-slate-100"><?= html_escape($detail->name) ?></div>
            <div class="text-xs text-slate-500"><?= html_escape($detail->email) ?> &middot; <?= html_escape($detail->phone) ?></div>
          </div>
          <span class="rounded-md px-2 py-1 text-[10px] font-black <?= $detail_tier[1] ?>"><?= html_escape($detail_tier[0]) ?></span>
        </div>
        <div class="mt-4 grid grid-cols-2 gap-3">
          <div class="rounded-lg border border-[#282b32] bg-[#111317] p-3">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Ukuran Favorit</div>
            <div class="mt-1 text-xl font-black text-[#ffb300]"><?= html_escape($favorite_size) ?></div>
          </div>
          <div class="rounded-lg border border-[#282b32] bg-[#111317] p-3">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Preferensi Warna</div>
            <div class="mt-1 text-sm font-black text-slate-100"><?= html_escape($favorite_color) ?></div>
          </div>
        </div>
        <div class="mt-3 rounded-lg border border-[#ffb300]/30 bg-[#ffb300]/5 p-4">
          <div class="flex justify-between text-[11px] text-slate-400"><span>Saldo Poin</span><span class="font-black text-[#ffb300]"><?= number_format((int) $detail->points, 0, ',', '.') ?></span></div>
          <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-[#282b32]"><div class="h-full rounded-full bg-[#ffb300]" style="width:<?= max(0, min(100, (int) $tier->percent)) ?>%"></div></div>
          <div class="mt-2 text-[11px] text-slate-500"><?= $tier->next ? 'Menuju '.$tier->next.' &middot; '.$tier->remaining.' poin lagi' : 'Tier tertinggi tercapai' ?></div>
        </div>
        <?php if (!empty($detail_orders)): ?>
          <div class="mt-4">
            <div class="mb-2 text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Transaksi Terakhir</div>
            <div class="space-y-1.5">
              <?php foreach ($detail_orders as $order): ?>
                <div class="flex justify-between rounded-md border border-[#282b32] bg-[#111317] px-3 py-2 text-xs">
                  <span class="font-mono text-slate-400"><?= html_escape($order->code) ?></span>
                  <span class="font-bold text-slate-100"><?= rupiah($order->total) ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </section>
    <?php endif; ?>
  </div>
</div>
<?php $this->load->view('obsidian/shell_close'); ?>
