<?php
$active = 'riwayat';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$json = function ($value) {
    return json_encode($value, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
};
$status_badge = function ($order) {
    $types = (string) (isset($order->return_types) ? $order->return_types : '');
    if (strpos($types, 'refund_dana') !== FALSE) {
        return array('Refund', 'bg-[#ef4444]/15 text-[#ef4444]');
    }
    if (strpos($types, 'tukar_ukuran') !== FALSE) {
        return array('Tukar', 'bg-[#ffb300]/15 text-[#ffb300]');
    }
    if ($order->status === 'batal') {
        return array('Batal', 'bg-[#282b32] text-slate-400');
    }
    if ($order->status === 'selesai') {
        return array('Paid', 'bg-[#10b981]/15 text-[#10b981]');
    }
    return array(ucwords(str_replace('_', ' ', $order->status)), 'bg-[#f59e0b]/15 text-[#f59e0b]');
};
?>
<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Riwayat Transaksi & Retur</h1>
    <p class="mt-1 text-xs text-slate-500">Pilih invoice untuk melihat rincian dan memproses retur.</p>
  </div>
  <form method="get" action="<?= site_url('riwayat') ?>" class="flex flex-wrap items-end gap-2">
    <div>
      <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Tanggal</label>
      <input type="date" name="tanggal" value="<?= html_escape($tanggal) ?>" class="rounded-md border border-[#282b32] bg-[#1a1c20] px-3 py-2 text-sm text-slate-100 outline-none focus:border-[#e5252a]/70">
    </div>
    <div>
      <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Status</label>
      <select name="status" class="rounded-md border border-[#282b32] bg-[#1a1c20] px-3 py-2 text-sm text-slate-100 outline-none focus:border-[#e5252a]/70">
        <option value="">Semua</option>
        <?php foreach (array('pending', 'menunggu_konfirmasi', 'diproses', 'siap_diambil', 'selesai', 'batal') as $s): ?>
          <option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= ucwords(str_replace('_', ' ', $s)) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Cari</label>
      <input name="q" value="<?= html_escape($q) ?>" placeholder="Invoice / nama / HP" class="w-44 rounded-md border border-[#282b32] bg-[#1a1c20] px-3 py-2 text-sm text-slate-100 outline-none placeholder:text-slate-600 focus:border-[#e5252a]/70">
    </div>
    <button type="submit" class="rounded-md bg-[#e5252a] px-4 py-2 text-sm font-black text-white transition hover:bg-[#d01e23]">Filter</button>
  </form>
</div>

<?php if ($flash): ?>
  <div class="mb-4 rounded-lg border border-[#10b981]/40 bg-[#10b981]/10 px-4 py-3 text-sm text-emerald-300"><?= html_escape($flash) ?></div>
<?php endif; ?>

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
  <div class="rounded-xl border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Transaksi Hari Ini</div>
    <div class="mt-2 text-2xl font-black text-slate-100"><?= (int) $kpi->orders ?></div>
  </div>
  <div class="rounded-xl border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Omzet Hari Ini</div>
    <div class="mt-2 text-2xl font-black text-[#ffb300]"><?= rupiah($kpi->omzet) ?></div>
  </div>
  <div class="rounded-xl border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Item Terjual</div>
    <div class="mt-2 text-2xl font-black text-slate-100"><?= (int) $kpi->items ?></div>
  </div>
  <div class="rounded-xl border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Retur Diproses</div>
    <div class="mt-2 text-2xl font-black text-[#ef4444]"><?= (int) $kpi->retur ?></div>
  </div>
</div>

<div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1.65fr)_minmax(380px,1fr)]">
  <section class="overflow-hidden rounded-xl border border-[#282b32] bg-[#1a1c20] shadow-panel">
    <div class="flex items-center justify-between border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Daftar Invoice</h2>
      <span class="text-[11px] text-slate-500"><?= count($orders) ?> transaksi</span>
    </div>
    <div class="max-h-[68vh] overflow-y-auto">
      <table class="w-full text-left text-sm">
        <thead class="sticky top-0 z-10 bg-[#111317] text-[10px] font-black uppercase tracking-wider text-slate-500">
          <tr><th class="px-5 py-3">Invoice</th><th class="px-5 py-3">Pembeli</th><th class="px-5 py-3 text-right">Total</th><th class="px-5 py-3">Status</th></tr>
        </thead>
        <tbody class="divide-y divide-[#282b32]">
          <?php if (empty($orders)): ?>
            <tr><td colspan="4" class="px-5 py-10 text-center text-slate-500">Tidak ada transaksi pada filter ini.</td></tr>
          <?php else: ?>
            <?php foreach ($orders as $order): ?>
              <?php $badge = $status_badge($order); ?>
              <tr data-detail="<?= (int) $order->id ?>" class="cursor-pointer transition hover:bg-[#22252b]">
                <td class="px-5 py-3">
                  <div class="font-mono text-xs font-bold text-[#ffb300]"><?= html_escape($order->code) ?></div>
                  <div class="text-[11px] text-slate-500"><?= date('H:i', strtotime($order->created_at)) ?> &middot; <?= html_escape(order_type_label($order->order_type)) ?></div>
                </td>
                <td class="px-5 py-3">
                  <div class="font-bold text-slate-100"><?= html_escape($order->customer_name) ?></div>
                  <div class="text-[11px] text-slate-500"><?= html_escape($order->phone) ?></div>
                </td>
                <td class="px-5 py-3 text-right font-black text-slate-100"><?= rupiah($order->total) ?></td>
                <td class="px-5 py-3"><span class="rounded-md px-2 py-1 text-[10px] font-black <?= $badge[1] ?>"><?= html_escape($badge[0]) ?></span></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>

  <section class="rounded-xl border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="mb-4 flex items-center justify-between">
      <div>
        <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Panel Retur</h2>
        <p class="mt-0.5 text-[11px] text-slate-500">Centang item lalu pilih tindakan.</p>
      </div>
      <span id="retur-invoice" class="rounded-md bg-[#111317] px-2 py-1 font-mono text-[10px] font-bold text-[#ffb300]">-</span>
    </div>

    <div id="retur-panel-content" class="min-h-[220px] rounded-lg border border-[#282b32] bg-[#111317] p-3">
      <p class="text-sm text-slate-500">Pilih transaksi di sebelah kiri.</p>
    </div>

    <form id="retur-form" class="mt-4 space-y-3">
      <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
      <input type="hidden" id="retur-order-id" name="order_id" value="">
      <input type="hidden" id="retur-item-id" name="item_id" value="">
      <input type="hidden" id="retur-size-from" name="size_from" value="">
      <div id="retur-selected" class="rounded-md border border-[#282b32] bg-[#111317] px-3 py-2 text-xs text-slate-500">Belum ada item dipilih.</div>
      <div>
        <label class="mb-1.5 block text-[10px] font-black uppercase tracking-widest text-slate-500">Jenis Retur</label>
        <div class="grid grid-cols-2 gap-2">
          <label class="flex cursor-pointer items-center gap-2 rounded-md border border-[#e5252a] bg-[#e5252a]/10 px-3 py-2 text-xs font-bold text-white">
            <input type="radio" name="type" value="tukar_ukuran" checked class="accent-[#e5252a]"> Tukar Ukuran
          </label>
          <label class="flex cursor-pointer items-center gap-2 rounded-md border border-[#282b32] bg-[#22252b] px-3 py-2 text-xs font-bold text-slate-400 hover:text-slate-100">
            <input type="radio" name="type" value="refund_dana" class="accent-[#e5252a]"> Refund Dana
          </label>
        </div>
      </div>
      <div id="size-to-wrap">
        <label class="mb-1 block text-[10px] font-black uppercase tracking-widest text-slate-500">Stok Varian Pengganti</label>
        <select id="retur-size-to" name="size_to" class="w-full rounded-md border border-[#282b32] bg-[#111317] px-3 py-2 text-sm text-slate-100 outline-none focus:border-[#e5252a]/70"></select>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="mb-1 block text-[10px] font-black uppercase tracking-widest text-slate-500">Jumlah</label>
          <input id="retur-qty" type="number" name="qty" min="1" value="1" class="w-full rounded-md border border-[#282b32] bg-[#111317] px-3 py-2 text-sm text-slate-100 outline-none focus:border-[#e5252a]/70">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-black uppercase tracking-widest text-slate-500">Alasan</label>
          <input name="reason" placeholder="Ukuran terlalu kecil" class="w-full rounded-md border border-[#282b32] bg-[#111317] px-3 py-2 text-sm text-slate-100 outline-none placeholder:text-slate-600 focus:border-[#e5252a]/70">
        </div>
      </div>
      <button type="submit" id="retur-submit" <?= $can_process ? '' : 'disabled' ?> class="w-full rounded-md bg-[#e5252a] py-2.5 text-xs font-black text-white transition hover:bg-[#d01e23] disabled:cursor-not-allowed disabled:bg-[#282b32] disabled:text-slate-500">Proses Retur</button>
    </form>
  </section>
</div>

<div class="mt-5 overflow-hidden rounded-xl border border-[#282b32] bg-[#1a1c20] shadow-panel">
  <div class="border-b border-[#282b32] px-5 py-4">
    <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Retur Terbaru</h2>
  </div>
  <div class="grid grid-cols-1 gap-3 p-5 sm:grid-cols-2 xl:grid-cols-4">
    <?php if (empty($returns)): ?>
      <p class="text-sm text-slate-500">Belum ada retur.</p>
    <?php else: ?>
      <?php foreach ($returns as $retur): ?>
        <div class="rounded-lg border border-[#282b32] bg-[#111317] p-3">
          <div class="flex justify-between"><span class="font-mono text-xs font-bold text-[#ffb300]"><?= html_escape($retur->return_no) ?></span><span class="text-[10px] text-slate-500"><?= date('d/m/Y H:i', strtotime($retur->created_at)) ?></span></div>
          <div class="mt-1 text-xs text-slate-300"><?= html_escape($retur->customer_name) ?> &middot; <?= html_escape($retur->order_code) ?></div>
          <div class="mt-1 text-[11px] text-slate-500"><?= $retur->type === 'tukar_ukuran' ? 'Tukar '.$retur->size_from.' &rarr; '.$retur->size_to : 'Refund '.rupiah($retur->amount) ?></div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<div id="toast" class="fixed bottom-5 right-5 z-[80] hidden max-w-sm rounded-lg border border-[#10b981]/40 bg-[#12241d] px-4 py-3 text-sm text-emerald-300 shadow-panel"></div>

<script>
  const csrfName = <?= $json($csrf_name) ?>;
  const csrfHash = <?= $json($csrf_hash) ?>;
  const detailUrl = <?= $json(site_url('riwayat/detail_ajax')) ?>;
  const returUrl = <?= $json(site_url('riwayat/proses_retur')) ?>;
  const panel = document.getElementById('retur-panel-content');
  const invoiceLabel = document.getElementById('retur-invoice');
  const toast = document.getElementById('toast');
  const returForm = document.getElementById('retur-form');
  const returTypeRadios = Array.from(document.querySelectorAll('input[name="type"]'));
  const sizeToWrap = document.getElementById('size-to-wrap');
  const sizeToSelect = document.getElementById('retur-size-to');
  const returSelected = document.getElementById('retur-selected');
  const returQty = document.getElementById('retur-qty');
  let activeOrderId = 0;

  function showToast(message, danger) {
    toast.textContent = message;
    toast.className = 'fixed bottom-5 right-5 z-[80] max-w-sm rounded-lg border px-4 py-3 text-sm shadow-panel ' + (danger ? 'border-[#ef4444]/40 bg-[#2a1518] text-red-300' : 'border-[#10b981]/40 bg-[#12241d] text-emerald-300');
    toast.classList.remove('hidden');
    setTimeout(function () { toast.classList.add('hidden'); }, 3200);
  }

  function selectedType() {
    const checked = returTypeRadios.find(function (radio) { return radio.checked; });
    return checked ? checked.value : 'tukar_ukuran';
  }

  function syncType() {
    sizeToWrap.style.display = selectedType() === 'tukar_ukuran' ? '' : 'none';
  }

  function populateSizes(variants, current) {
    sizeToSelect.innerHTML = '';
    Object.keys(variants).sort().forEach(function (size) {
      const stock = Number(variants[size] || 0);
      const option = document.createElement('option');
      option.value = size;
      option.textContent = size + ' (stok ' + stock + ')';
      if (size === current) option.selected = true;
      sizeToSelect.appendChild(option);
    });
  }

  async function openDetail(id) {
    activeOrderId = id;
    panel.innerHTML = '<p class="text-sm text-slate-500">Memuat rincian invoice...</p>';
    try {
      const response = await fetch(detailUrl + '/' + id, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
      const result = await response.json();
      if (!result.ok) throw new Error(result.message);
      panel.innerHTML = result.html;
      const detailCode = panel.querySelector('[data-invoice]');
      if (detailCode) invoiceLabel.textContent = detailCode.dataset.invoice;
    } catch (error) {
      panel.innerHTML = '<p class="text-sm text-[#ef4444]">Gagal memuat detail transaksi.</p>';
    }
  }

  document.querySelectorAll('[data-detail]').forEach(function (row) {
    row.addEventListener('click', function () { openDetail(row.dataset.detail); });
  });

  document.addEventListener('change', function (event) {
    const checkbox = event.target;
    if (!checkbox.matches('[data-retur-item]')) return;
    document.querySelectorAll('[data-retur-item]').forEach(function (other) {
      if (other !== checkbox) other.checked = false;
    });
    if (!checkbox.checked) {
      document.getElementById('retur-order-id').value = '';
      document.getElementById('retur-item-id').value = '';
      document.getElementById('retur-size-from').value = '';
      returSelected.textContent = 'Belum ada item dipilih.';
      sizeToSelect.innerHTML = '';
      return;
    }
    const data = checkbox.dataset;
    document.getElementById('retur-order-id').value = data.orderId;
    document.getElementById('retur-item-id').value = data.itemId;
    document.getElementById('retur-size-from').value = data.sizeFrom;
    returQty.max = data.maxQty;
    returQty.value = 1;
    returSelected.textContent = data.productName + ' · ' + data.sizeFrom + ' · sisa ' + data.maxQty + ' pcs';
    let variants = {};
    try { variants = JSON.parse(data.variants || '{}'); } catch (error) { variants = {}; }
    populateSizes(variants, data.sizeFrom);
  });

  returTypeRadios.forEach(function (radio) { radio.addEventListener('change', syncType); });
  syncType();

  returForm.addEventListener('submit', async function (event) {
    event.preventDefault();
    const body = new URLSearchParams(new FormData(returForm));
    body.set(csrfName, csrfHash);
    if (selectedType() === 'refund_dana') body.delete('size_to');
    try {
      const response = await fetch(returUrl, { method: 'POST', body: body, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
      const result = await response.json();
      if (!result.ok) throw new Error(result.message);
      showToast(result.message, false);
      if (activeOrderId) openDetail(activeOrderId);
    } catch (error) {
      showToast(error.message || 'Gagal memproses retur.', true);
    }
  });

  const firstRow = document.querySelector('[data-detail]');
  if (firstRow) openDetail(firstRow.dataset.detail);
</script>
<?php $this->load->view('obsidian/shell_close'); ?>
