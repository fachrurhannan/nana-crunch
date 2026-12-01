<?php
$active = 'laporan';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$json = function ($value) {
    return json_encode($value, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
};
$top_names = array();
$top_qty = array();
foreach ($top_products as $product) {
    $top_names[] = $product->sku;
    $top_qty[] = (int) $product->qty;
}
$trend_labels = isset($trend_labels) ? $trend_labels : array();
$trend_omzet = isset($trend_omzet) ? $trend_omzet : array();
$trend_orders = isset($trend_orders) ? $trend_orders : array();
$category_labels = isset($category_labels) ? $category_labels : array();
$category_values = isset($category_values) ? $category_values : array();
?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Laporan & Analitik</h1>
    <p class="mt-1 text-xs text-slate-500">Ringkasan penjualan <?= html_escape($dari) ?> s/d <?= html_escape($sampai) ?> &middot; performa kasir dan perimeter toko.</p>
  </div>
  <form method="get" action="<?= site_url('laporan') ?>" class="flex flex-wrap items-end gap-2">
    <div>
      <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Dari</label>
      <input type="date" name="dari" value="<?= html_escape($dari) ?>" class="rounded-md border border-[#282b32] bg-[#1a1c20] px-3 py-2 text-sm text-slate-100 outline-none focus:border-[#e5252a]/70">
    </div>
    <div>
      <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Sampai</label>
      <input type="date" name="sampai" value="<?= html_escape($sampai) ?>" class="rounded-md border border-[#282b32] bg-[#1a1c20] px-3 py-2 text-sm text-slate-100 outline-none focus:border-[#e5252a]/70">
    </div>
    <button type="submit" class="rounded-md bg-[#e5252a] px-4 py-2 text-sm font-black text-white transition hover:bg-[#d01e23]">Terapkan</button>
  </form>
</div>

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
  <div class="rounded-xl border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Omzet</div>
    <div class="mt-2 text-2xl font-black tracking-tight text-[#ffb300]"><?= rupiah($omzet_kotor) ?></div>
    <div class="mt-2 text-[11px] text-slate-500">Sebelum diskon <?= rupiah($total_diskon) ?></div>
  </div>
  <div class="rounded-xl border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">COGS / HPP</div>
    <div class="mt-2 text-2xl font-black tracking-tight text-[#ef4444]"><?= rupiah($total_hpp) ?></div>
    <div class="mt-2 text-[11px] text-slate-500">Biaya pokok terjual</div>
  </div>
  <div class="rounded-xl border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Laba Kotor</div>
    <div class="mt-2 text-2xl font-black tracking-tight text-[#10b981]"><?= rupiah($laba_kotor) ?></div>
    <div class="mt-2 text-[11px] text-slate-500">Margin <?= number_format((float) $margin, 1, ',', '.') ?>%</div>
  </div>
  <div class="rounded-xl border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Total Transaksi</div>
    <div class="mt-2 text-2xl font-black tracking-tight text-slate-100"><?= (int) $orders ?></div>
    <div class="mt-2 text-[11px] text-slate-500">Struk berhasil</div>
  </div>
</div>

<div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1.8fr)_minmax(300px,1fr)]">
  <section class="rounded-xl border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
      <div>
        <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Tren Penjualan Harian</h2>
        <p class="mt-0.5 text-[11px] text-slate-500">Omzet emas &middot; lonjakan transaksi merah</p>
      </div>
      <div class="flex items-center gap-3 text-[11px] text-slate-400">
        <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-[#ffb300]"></span>Omzet</span>
        <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-[#e5252a]"></span>Transaksi</span>
      </div>
    </div>
    <div class="h-[320px]"><canvas id="trendChart"></canvas></div>
  </section>

  <section class="rounded-xl border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="mb-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Kategori Busana</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Kontribusi omzet per kategori</p>
    </div>
    <div class="h-[260px]"><canvas id="categoryChart"></canvas></div>
  </section>
</div>

<div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_minmax(320px,0.7fr)]">
  <section class="overflow-hidden rounded-xl border border-[#282b32] bg-[#1a1c20] shadow-panel">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Ranking 10 Fast-Moving</h2>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="bg-[#111317] text-[10px] font-bold uppercase tracking-wider text-slate-500">
          <tr><th class="px-5 py-3">#</th><th class="px-5 py-3">SKU</th><th class="px-5 py-3">Produk</th><th class="px-5 py-3 text-right">Qty</th><th class="px-5 py-3 text-right">Omzet</th><th class="px-5 py-3 text-right">Laba</th></tr>
        </thead>
        <tbody class="divide-y divide-[#282b32]">
          <?php if (empty($top_products)): ?>
            <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">Belum ada transaksi pada rentang ini.</td></tr>
          <?php else: ?>
            <?php foreach ($top_products as $index => $product): ?>
              <?php $laba = (int) $product->revenue - (int) $product->hpp; ?>
              <tr class="transition hover:bg-[#22252b]">
                <td class="px-5 py-3 text-xs font-black text-[#ffb300]"><?= (int) $index + 1 ?></td>
                <td class="px-5 py-3 font-mono text-xs text-[#ffb300]"><?= html_escape($product->sku) ?></td>
                <td class="px-5 py-3 text-slate-200"><?= html_escape($product->name) ?></td>
                <td class="px-5 py-3 text-right font-black"><?= (int) $product->qty ?></td>
                <td class="px-5 py-3 text-right"><?= rupiah($product->revenue) ?></td>
                <td class="px-5 py-3 text-right font-bold text-[#10b981]"><?= rupiah($laba) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>

  <section class="rounded-xl border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="mb-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Produk Terlaris</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Jumlah unit terjual</p>
    </div>
    <div class="h-[320px]"><canvas id="topChart"></canvas></div>
  </section>
</div>

<script>
  const money = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });
  const gridColor = 'rgba(148, 163, 184, 0.10)';
  const tickColor = '#64748b';
  const trendLabels = <?= $json($trend_labels) ?>;

  new Chart(document.getElementById('trendChart'), {
    data: {
      labels: trendLabels,
      datasets: [
        {
          type: 'bar',
          label: 'Transaksi',
          data: <?= $json($trend_orders) ?>,
          backgroundColor: trendLabels.map(function (label) {
            return String(label).indexOf('26') !== -1 ? '#e5252a' : 'rgba(229, 37, 42, 0.35)';
          }),
          hoverBackgroundColor: '#ef4444',
          borderRadius: 4,
          yAxisID: 'y1',
          order: 2
        },
        {
          type: 'line',
          label: 'Omzet',
          data: <?= $json($trend_omzet) ?>,
          borderColor: '#ffb300',
          backgroundColor: 'rgba(255, 179, 0, 0.12)',
          fill: true,
          tension: 0.35,
          pointRadius: 0,
          pointHoverRadius: 4,
          borderWidth: 2,
          yAxisID: 'y',
          order: 1
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: { mode: 'index', intersect: false },
      plugins: {
        legend: { display: false },
        tooltip: { callbacks: { label: function (ctx) { return ctx.dataset.label + ': ' + (ctx.dataset.label === 'Transaksi' ? ctx.parsed.y + ' struk' : money.format(ctx.parsed.y)); } } }
      },
      scales: {
        x: { grid: { color: gridColor }, ticks: { color: tickColor, maxTicksLimit: 10 } },
        y: { beginAtZero: true, position: 'left', grid: { color: gridColor }, ticks: { color: '#ffb300', callback: function (v) { return money.format(v); } } },
        y1: { beginAtZero: true, position: 'right', grid: { display: false }, ticks: { color: '#e5252a', precision: 0 } }
      }
    }
  });

  new Chart(document.getElementById('categoryChart'), {
    type: 'doughnut',
    data: {
      labels: <?= $json($category_labels) ?>,
      datasets: [{
        data: <?= $json($category_values) ?>,
        backgroundColor: ['#ffb300', '#e5252a', '#10b981', '#f59e0b', '#ef4444', '#64748b', '#a855f7', '#0ea5e9'],
        borderColor: '#1a1c20',
        borderWidth: 3
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: '62%',
      plugins: {
        legend: { position: 'right', labels: { color: '#94a3b8', boxWidth: 10, font: { size: 10 } } },
        tooltip: { callbacks: { label: function (ctx) { return ctx.label + ': ' + money.format(ctx.parsed); } } }
      }
    }
  });

  new Chart(document.getElementById('topChart'), {
    type: 'bar',
    data: {
      labels: <?= $json($top_names) ?>,
      datasets: [{
        label: 'Terjual',
        data: <?= $json($top_qty) ?>,
        backgroundColor: 'rgba(255, 179, 0, 0.75)',
        hoverBackgroundColor: '#f59e0b',
        borderRadius: 6,
        borderSkipped: false
      }]
    },
    options: {
      indexAxis: 'y',
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: { callbacks: { label: function (ctx) { return ctx.parsed.x + ' pcs'; } } }
      },
      scales: {
        x: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: tickColor, precision: 0 } },
        y: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 10 } } }
      }
    }
  });
</script>
<?php $this->load->view('obsidian/shell_close'); ?>
