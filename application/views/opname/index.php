<?php
$active = 'opname';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$json = function ($value) {
    return json_encode($value, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
};
$net_text = (int) $net_diff < 0 ? (string) (int) $net_diff.' Pcs' : '+'.(int) $net_diff.' Pcs';
$impact_text = (int) $impact < 0 ? '-'.rupiah(abs((int) $impact)) : rupiah((int) $impact);
?>
<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Opname & Rekonsiliasi Stok</h1>
    <p class="mt-1 text-xs text-slate-500">Scan SKU/ukuran, isi stok fisik, lalu simpan draft atau finalisasi perubahan.</p>
  </div>
  <form method="get" action="<?= site_url('opname') ?>" class="w-full sm:w-[440px]">
    <label class="mb-1 block text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Quick Barcode Scanner</label>
    <div class="relative">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500"><path d="M4 5v14M8 5v14M12 5v14M16 5v14M20 5v14"/></svg>
      <input id="q" name="q" type="search" autocomplete="off" data-f2-target value="<?= html_escape($q) ?>" placeholder="Contoh: KMJ-001-M" class="h-11 w-full rounded-md border border-[#282b32] bg-[#1a1c20] pl-9 pr-16 text-sm text-slate-100 outline-none placeholder:text-slate-600 focus:border-[#e5252a]/70 focus:ring-2 focus:ring-[#e5252a]/10">
      <kbd class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 rounded border border-[#282b32] bg-[#22252b] px-1.5 py-0.5 text-[10px] font-bold text-slate-500">[F2]</kbd>
    </div>
  </form>
</div>

<?php if ($audit_flash): ?>
  <div class="mb-4 rounded-lg border border-[#10b981]/40 bg-[#10b981]/10 px-4 py-3 text-sm text-emerald-300"><?= html_escape($audit_flash) ?></div>
<?php endif; ?>

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
  <div class="rounded-xl border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Total SKU Terhitung</div>
    <div class="mt-2 text-2xl font-black text-slate-100"><?= (int) $audited_count ?><span class="text-base font-bold text-slate-500">/<?= (int) $total_variants ?></span></div>
    <div class="mt-2 text-[11px] font-bold text-[#ffb300]"><?= (int) $audit_percent ?>% dari seluruh varian</div>
    <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-[#282b32]"><div class="h-full rounded-full bg-[#ffb300]" style="width:<?= max(0, min(100, (int) $audit_percent)) ?>%"></div></div>
  </div>
  <div class="rounded-xl border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Akurasi Stok</div>
    <div id="stat-diff" class="mt-2 text-2xl font-black text-[#ef4444]"><?= html_escape($net_text) ?></div>
    <div class="mt-2 text-[11px] text-slate-500"><?= (int) $diff_count ?> varian berselisih</div>
  </div>
  <div class="rounded-xl border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Dampak Nilai</div>
    <div id="stat-impact" class="mt-2 text-2xl font-black text-[#ef4444]"><?= html_escape($impact_text) ?></div>
    <div class="mt-2 text-[11px] text-slate-500">Estimasi selisih nilai stok</div>
  </div>
  <div class="rounded-xl border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Status Audit</div>
    <div id="stat-draft" class="mt-2 text-2xl font-black text-[#ffb300]"><?= (int) $draft_count ?> Draft</div>
    <div class="mt-2 text-[11px] text-slate-500">Menunggu finalisasi stok</div>
  </div>
</div>

<div class="mt-5 rounded-xl border border-[#282b32] bg-[#1a1c20] p-4 shadow-panel">
  <input type="hidden" name="<?= html_escape($csrf_name) ?>" id="csrf-token" value="<?= html_escape($csrf_hash) ?>">
  <div class="grid grid-cols-1 gap-4 lg:grid-cols-[180px_minmax(0,1fr)_minmax(0,1fr)]">
    <div>
      <label class="mb-1 block text-[10px] font-black uppercase tracking-widest text-slate-500">Mode Simpan</label>
      <select id="mode" class="w-full rounded-md border border-[#282b32] bg-[#111317] px-3 py-2 text-sm text-slate-100 outline-none focus:border-[#e5252a]/70">
        <option value="draft">Draft (catat saja)</option>
        <option value="adjust">Adjust (update stok)</option>
      </select>
    </div>
    <div>
      <label class="mb-1 block text-[10px] font-black uppercase tracking-widest text-slate-500">Auditor</label>
      <input id="audited_by" value="Kasir POS" class="w-full rounded-md border border-[#282b32] bg-[#111317] px-3 py-2 text-sm text-slate-100 outline-none focus:border-[#e5252a]/70">
    </div>
    <div>
      <label class="mb-1 block text-[10px] font-black uppercase tracking-widest text-slate-500">Catatan Opname</label>
      <input id="note" placeholder="Contoh: Opname harian gudang" class="w-full rounded-md border border-[#282b32] bg-[#111317] px-3 py-2 text-sm text-slate-100 outline-none placeholder:text-slate-600 focus:border-[#e5252a]/70">
    </div>
  </div>
</div>

<section class="mt-5 overflow-hidden rounded-xl border border-[#282b32] bg-[#1a1c20] shadow-panel">
  <div class="overflow-x-auto">
    <table class="w-full text-left text-sm">
      <thead class="bg-[#111317] text-[10px] font-black uppercase tracking-wider text-slate-500">
        <tr>
          <th class="px-5 py-3">Varian Produk</th>
          <th class="px-5 py-3 text-right">Stok Sistem</th>
          <th class="px-5 py-3 text-right">Stok Fisik</th>
          <th class="px-5 py-3 text-right">Selisih</th>
          <th class="px-5 py-3">Status</th>
          <th class="px-5 py-3 text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-[#282b32]">
        <?php if (empty($variants)): ?>
          <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">Varian tidak ditemukan.</td></tr>
        <?php else: ?>
          <?php foreach ($variants as $row): ?>
            <?php
            $system = (int) $row->system_stock;
            $last = $row->audit_stock !== NULL ? (int) $row->audit_stock : $system;
            $diff = $last - $system;
            $diff_class = $diff > 0 ? 'bg-[#10b981]/15 text-[#10b981]' : ($diff < 0 ? 'bg-[#ef4444]/15 text-[#ef4444]' : 'bg-[#282b32] text-slate-400');
            $status = $row->audit_status === 'draft' ? 'draft' : ($row->audit_status === 'adjusted' ? 'adjusted' : 'none');
            $status_label = $status === 'draft' ? 'Draft' : ($status === 'adjusted' ? 'Final' : 'Belum dicek');
            $status_class = $status === 'draft' ? 'bg-[#ffb300]/10 text-[#ffb300]' : ($status === 'adjusted' ? 'bg-[#10b981]/10 text-[#10b981]' : 'bg-[#282b32] text-slate-500');
            ?>
            <tr class="transition hover:bg-[#22252b]"
                data-product-id="<?= (int) $row->product_id ?>"
                data-size="<?= html_escape($row->size) ?>"
                data-system="<?= $system ?>"
                data-price="<?= (int) $row->price ?>"
                data-status="<?= $status ?>"
                data-key="<?= html_escape(strtoupper($row->sku.'|'.$row->size)) ?>">
              <td class="px-5 py-3">
                <div class="font-mono text-xs font-bold text-[#ffb300]"><?= html_escape($row->sku) ?>-<?= html_escape($row->size) ?></div>
                <div class="mt-0.5 text-sm font-bold text-slate-100"><?= html_escape($row->name) ?></div>
                <div class="mt-0.5 text-[11px] text-slate-500"><?= html_escape($row->category_name) ?> &middot; <?= rupiah($row->price) ?></div>
              </td>
              <td class="px-5 py-3 text-right"><span data-system-text class="font-black text-slate-100"><?= $system ?></span></td>
              <td class="px-5 py-3 text-right">
                <input type="number" min="0" value="<?= $last ?>" data-physical class="physical h-9 w-24 rounded-md border border-[#282b32] bg-[#111317] px-3 text-right text-sm font-bold text-slate-100 outline-none focus:border-[#e5252a]/70">
              </td>
              <td class="px-5 py-3 text-right">
                <span data-diff class="rounded-md px-2 py-1 text-xs font-black <?= $diff_class ?>"><?= $diff > 0 ? '+'.$diff : (string) $diff ?></span>
              </td>
              <td class="px-5 py-3">
                <span data-status-label class="rounded-md px-2 py-1 text-[11px] font-bold <?= $status_class ?>"><?= $status_label ?></span>
              </td>
              <td class="px-5 py-3 text-right">
                <button type="button" data-save-one class="rounded-md border border-[#ffb300]/50 px-3 py-1.5 text-[11px] font-bold text-[#ffb300] hover:bg-[#ffb300]/10">Simpan</button>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>

<div class="fixed bottom-0 left-20 right-0 z-30 border-t border-[#282b32] bg-[#111317]/95 px-5 py-3 backdrop-blur">
  <div class="mx-auto flex max-w-[1640px] flex-wrap items-center justify-between gap-3">
    <div class="text-xs text-slate-500">Perubahan belum disimpan akan tetap ada di halaman selama sesi ini.</div>
    <div class="flex gap-2">
      <button type="button" id="save-draft" class="rounded-md border border-[#ffb300] bg-[#ffb300]/10 px-5 py-2.5 text-xs font-black text-[#ffb300] transition hover:bg-[#ffb300]/20">Simpan Draft</button>
      <button type="button" id="finalize-stock" class="rounded-md bg-[#e5252a] px-5 py-2.5 text-xs font-black text-white shadow-glow transition hover:bg-[#d01e23]">Finalisasi Stok</button>
    </div>
  </div>
</div>

<div id="toast" class="fixed bottom-24 right-5 z-[80] hidden max-w-sm rounded-lg border border-[#10b981]/40 bg-[#12241d] px-4 py-3 text-sm text-emerald-300 shadow-panel"></div>

<script>
  const csrfName = <?= $json($csrf_name) ?>;
  const csrfHash = <?= $json($csrf_hash) ?>;
  const endpoint = <?= $json(site_url('opname/simpan_rekonsiliasi')) ?>;
  const rows = Array.from(document.querySelectorAll('tr[data-product-id]'));
  const toast = document.getElementById('toast');
  const noteInput = document.getElementById('note');
  const auditorInput = document.getElementById('audited_by');

  function showToast(message, danger) {
    toast.textContent = message;
    toast.className = 'fixed bottom-24 right-5 z-[80] max-w-sm rounded-lg border px-4 py-3 text-sm shadow-panel ' + (danger ? 'border-[#ef4444]/40 bg-[#2a1518] text-red-300' : 'border-[#10b981]/40 bg-[#12241d] text-emerald-300');
    toast.classList.remove('hidden');
    setTimeout(function () { toast.classList.add('hidden'); }, 3200);
  }

  function badgeClasses(diff) {
    if (diff > 0) return 'bg-[#10b981]/15 text-[#10b981]';
    if (diff < 0) return 'bg-[#ef4444]/15 text-[#ef4444]';
    return 'bg-[#282b32] text-slate-400';
  }

  function refreshRow(tr) {
    const system = Number(tr.dataset.system);
    const input = tr.querySelector('.physical');
    const physical = input.value === '' ? system : Number(input.value);
    const diff = physical - system;
    const badge = tr.querySelector('[data-diff]');
    badge.textContent = diff > 0 ? '+' + diff : String(diff);
    badge.className = 'rounded-md px-2 py-1 text-xs font-black ' + badgeClasses(diff);
  }

  function refreshStats() {
    let diff = 0;
    let impact = 0;
    let changed = 0;
    rows.forEach(function (tr) {
      const system = Number(tr.dataset.system);
      const input = tr.querySelector('.physical');
      if (input.value === '') return;
      const rowDiff = Number(input.value) - system;
      if (rowDiff !== 0) {
        changed++;
        diff += rowDiff;
        impact += rowDiff * Number(tr.dataset.price || 0);
      }
    });
    document.getElementById('stat-diff').textContent = (diff < 0 ? diff : '+' + diff) + ' Pcs';
    document.getElementById('stat-impact').textContent = impact < 0 ? '-Rp ' + Math.abs(impact).toLocaleString('id-ID') : 'Rp ' + impact.toLocaleString('id-ID');
    document.getElementById('stat-draft').textContent = rows.filter(function (tr) { return tr.dataset.status === 'draft'; }).length + ' Draft';
    return changed;
  }

  rows.forEach(function (tr) {
    tr.querySelector('.physical').addEventListener('input', function () { refreshRow(tr); refreshStats(); });
  });

  document.addEventListener('click', function (event) {
    const button = event.target.closest('[data-save-one]');
    if (button) saveRows([button.closest('tr')], document.getElementById('mode').value);
  });

  document.getElementById('save-draft').addEventListener('click', function () { saveRows(selectedRows(), 'draft'); });
  document.getElementById('finalize-stock').addEventListener('click', function () { saveRows(selectedRows(), 'adjust'); });

  function selectedRows() {
    return rows.filter(function (tr) { return tr.querySelector('.physical').value !== ''; });
  }

  async function saveRows(selected, mode) {
    const items = selected.map(function (tr) {
      return {
        product_id: Number(tr.dataset.productId),
        size: tr.dataset.size,
        physical_stock: Number(tr.querySelector('.physical').value)
      };
    });
    if (!items.length) {
      showToast('Isi stok fisik minimal satu varian.', true);
      return;
    }

    const body = new URLSearchParams();
    body.append(csrfName, csrfHash);
    body.append('mode', mode);
    body.append('note', noteInput.value);
    body.append('audited_by', auditorInput.value);
    body.append('items', JSON.stringify(items));

    try {
      const response = await fetch(endpoint, { method: 'POST', body: body, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
      const result = await response.json();
      if (!result.ok) throw new Error(result.message || 'Gagal menyimpan.');

      selected.forEach(function (tr) {
        const physical = Number(tr.querySelector('.physical').value);
        if (mode === 'adjust') {
          tr.dataset.system = String(physical);
          tr.querySelector('[data-system-text]').textContent = String(physical);
        }
        tr.dataset.status = mode === 'adjust' ? 'adjusted' : 'draft';
        const label = tr.querySelector('[data-status-label]');
        label.textContent = mode === 'adjust' ? 'Final' : 'Draft';
        label.className = 'rounded-md px-2 py-1 text-[11px] font-bold ' + (mode === 'adjust' ? 'bg-[#10b981]/10 text-[#10b981]' : 'bg-[#ffb300]/10 text-[#ffb300]');
        refreshRow(tr);
      });
      refreshStats();
      showToast(result.message, false);
    } catch (error) {
      showToast(error.message || 'Gagal menyimpan.', true);
    }
  }

  const searchInput = document.getElementById('q');
  searchInput.addEventListener('keydown', function (event) {
    if (event.key !== 'Enter') return;
    const needle = searchInput.value.trim().toUpperCase();
    if (!needle) return;
    const match = rows.find(function (tr) {
      return tr.dataset.key === needle || tr.dataset.key.endsWith('|' + needle) || tr.dataset.key.includes(needle);
    });
    if (!match) return;
    event.preventDefault();
    rows.forEach(function (tr) { tr.classList.remove('ring-2', 'ring-[#e5252a]/60'); });
    match.classList.add('ring-2', 'ring-[#e5252a]/60');
    match.scrollIntoView({ behavior: 'smooth', block: 'center' });
    const input = match.querySelector('.physical');
    input.focus();
    input.select();
  });

  refreshStats();
</script>
<?php $this->load->view('obsidian/shell_close'); ?>
