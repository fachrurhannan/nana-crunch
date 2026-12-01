<?php
$active = 'pos';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');

$img_url = function ($file) {
    $url = product_image($file);
    return $url ? $url : NULL;
};
$query = array();
if ($filters['q'] !== '') {
    $query['q'] = $filters['q'];
}
$category_url = function ($id) use ($query) {
    $params = $query;
    if ($id) {
        $params['kategori'] = $id;
    }
    return site_url('pos'.($params ? '?'.http_build_query($params) : ''));
};
$all_count = 0;
foreach ($categories as $category) {
    $all_count += (int) $category->total_produk;
}
$cart_count = 0;
foreach ($cart['items'] as $line) {
    $cart_count += (int) $line->qty;
}
$json = function ($value) {
    return json_encode($value, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
};
?>
<?php if ($pos_success): ?>
  <div class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-[#10b981]/40 bg-[#10b981]/10 px-4 py-3 text-sm text-emerald-300">
    <span><?= html_escape($pos_success) ?></span>
    <?php if (!empty($pos_invoice)): ?>
      <?php $invoice_url = site_url('pos/cetak_struk/'.rawurlencode($pos_invoice)); ?>
      <span class="flex items-center gap-2">
        <a href="<?= $invoice_url ?>" target="_blank" rel="noopener" class="rounded-lg bg-[#ffb300] px-3 py-1.5 text-xs font-extrabold text-[#111317] transition hover:bg-[#f59e0b]">Cetak Struk 58mm</a>
        <a href="<?= $invoice_url.'?paper=80' ?>" target="_blank" rel="noopener" class="rounded-lg border border-[#10b981]/50 px-3 py-1.5 text-xs font-bold text-emerald-300 transition hover:bg-[#10b981]/10">80mm</a>
      </span>
    <?php endif; ?>
  </div>
<?php endif; ?>
<?php if ($pos_error): ?>
  <div class="mb-4 rounded-xl border border-[#ef4444]/40 bg-[#ef4444]/10 px-4 py-3 text-sm text-red-300"><?= html_escape($pos_error) ?></div>
<?php endif; ?>

<div class="grid grid-cols-12 gap-5">
  <section class="col-span-12 min-w-0 xl:col-span-8">
    <div class="rounded-xl border border-[#282b32] bg-[#1a1c20] p-4 shadow-panel">
      <form method="get" action="<?= site_url('pos') ?>" class="relative">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500"><circle cx="11" cy="11" r="7"/><path d="m16 16 4 4"/></svg>
        <input id="product-search" type="search" data-f2-target name="q" value="<?= html_escape($filters['q']) ?>" placeholder="Cari nama produk atau scan SKU / barcode..." autofocus class="h-12 w-full rounded-lg border border-[#282b32] bg-[#111317] pl-12 pr-28 text-sm text-slate-100 outline-none transition placeholder:text-slate-600 focus:border-[#e5252a]/70 focus:ring-2 focus:ring-[#e5252a]/10">
        <?php if ($filters['category_id']): ?><input type="hidden" name="kategori" value="<?= (int) $filters['category_id'] ?>"><?php endif; ?>
        <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md bg-[#e5252a] px-4 py-2 text-xs font-extrabold text-white transition hover:bg-[#d01e23]">Cari</button>
      </form>

      <div class="mt-4 flex flex-wrap items-center gap-2">
        <a href="<?= $category_url(0) ?>" class="rounded-full border px-3 py-1.5 text-xs font-bold transition <?= empty($filters['category_id']) ? 'border-[#ffb300] bg-[#ffb300] text-[#111317]' : 'border-[#282b32] bg-[#22252b] text-slate-400 hover:text-slate-100' ?>">Semua <span class="opacity-70">(<?= (int) $all_count ?>)</span></a>
        <?php foreach ($categories as $category): ?>
          <a href="<?= $category_url($category->id) ?>" class="rounded-full border px-3 py-1.5 text-xs font-bold transition <?= (int) $filters['category_id'] === (int) $category->id ? 'border-[#ffb300] bg-[#ffb300] text-[#111317]' : 'border-[#282b32] bg-[#22252b] text-slate-400 hover:text-slate-100' ?>"><?= html_escape($category->name) ?> <span class="opacity-70">(<?= (int) $category->total_produk ?>)</span></a>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="mb-3 mt-6 flex items-center justify-between">
      <h2 class="text-xs font-black uppercase tracking-[0.24em] text-slate-400">Katalog Produk</h2>
      <span class="text-xs text-slate-500"><?= count($products) ?> produk tersedia</span>
    </div>

    <?php if (empty($products)): ?>
      <div class="rounded-xl border border-dashed border-[#282b32] bg-[#1a1c20] px-6 py-16 text-center">
        <div class="text-sm font-bold text-slate-300">Produk tidak ditemukan.</div>
        <div class="mt-1 text-xs text-slate-500">Coba kata kunci lain atau pilih kategori berbeda.</div>
      </div>
    <?php else: ?>
      <div class="grid grid-cols-2 gap-3 lg:grid-cols-3">
        <?php foreach ($products as $product): ?>
          <?php
          $stocks = isset($size_stocks[$product->id]) ? $size_stocks[$product->id] : array();
          $ready = FALSE;
          foreach ($stocks as $stock) {
              if ((int) $stock > 0) { $ready = TRUE; break; }
          }
          $src = $img_url($product->image);
          ?>
          <article class="group flex flex-col overflow-hidden rounded-xl border border-[#282b32] bg-[#1a1c20] shadow-panel transition hover:border-[#e5252a]/45 hover:bg-[#22252b]">
            <div class="relative aspect-[4/3] overflow-hidden bg-[#111317]">
              <?php if ($src): ?>
                <img src="<?= html_escape($src) ?>" alt="<?= html_escape($product->name) ?>" loading="lazy" class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.04]">
              <?php else: ?>
                <div class="grid h-full w-full place-items-center text-slate-700">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" class="h-10 w-10"><rect x="3" y="6" width="18" height="14" rx="2"/><path d="M8 6V4h8v2M3 13h18"/></svg>
                </div>
              <?php endif; ?>
              <span class="absolute left-2 top-2 rounded-md bg-[#111317]/90 px-2 py-1 font-mono text-[10px] font-bold tracking-wide text-[#ffb300] backdrop-blur"><?= html_escape($product->sku) ?></span>
              <span class="absolute right-2 top-2 rounded-md px-2 py-1 text-[10px] font-bold <?= $ready ? 'bg-[#10b981]/15 text-[#10b981]' : 'bg-[#ef4444]/15 text-[#ef4444]' ?>"><?= $ready ? 'STOK OK' : 'HABIS' ?></span>
            </div>
            <div class="flex flex-1 flex-col p-3">
              <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500"><?= html_escape($product->category_name ? $product->category_name : 'Apparel') ?></div>
              <h3 class="mt-1 line-clamp-2 min-h-[2.4rem] text-sm font-bold leading-tight text-slate-100"><?= html_escape($product->name) ?></h3>
              <div class="mt-2 flex items-baseline justify-between">
                <span class="text-sm font-black text-[#ffb300]"><?= rupiah($product->price) ?></span>
                <span class="text-[10px] text-slate-500">S <?= isset($stocks['S']) ? (int) $stocks['S'] : 0 ?> &middot; M <?= isset($stocks['M']) ? (int) $stocks['M'] : 0 ?></span>
              </div>
              <?= form_open('pos/tambah', array('class' => 'mt-3 space-y-2')) ?>
                <?= form_hidden('product_id', $product->id) ?>
                <?= form_hidden('q', $filters['q']) ?>
                <?= form_hidden('kategori', $filters['category_id']) ?>
                <div class="grid grid-cols-[minmax(0,1fr)_62px] gap-2">
                  <select name="size" required class="rounded-md border border-[#282b32] bg-[#111317] px-2 py-2 text-xs text-slate-200 outline-none focus:border-[#e5252a]/70">
                    <?php foreach ($sizes as $size): ?>
                      <?php $stock = isset($stocks[$size]) ? (int) $stocks[$size] : 0; ?>
                      <option value="<?= $size ?>" <?= $stock < 1 ? 'disabled' : '' ?>><?= $size ?><?= $stock > 0 ? ' ('.$stock.')' : ' habis' ?></option>
                    <?php endforeach; ?>
                  </select>
                  <input type="number" name="qty" value="1" min="1" max="10" required class="rounded-md border border-[#282b32] bg-[#111317] px-2 py-2 text-center text-xs text-slate-200 outline-none focus:border-[#e5252a]/70">
                </div>
                <button type="submit" <?= $ready ? '' : 'disabled' ?> class="w-full rounded-md bg-[#e5252a] py-2 text-xs font-black text-white transition hover:bg-[#d01e23] disabled:cursor-not-allowed disabled:bg-[#282b32] disabled:text-slate-500">+ Tambah ke Keranjang</button>
              <?= form_close() ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <aside class="col-span-12 self-start xl:col-span-4 xl:sticky xl:top-20">
    <div class="overflow-hidden rounded-xl border border-[#282b32] bg-[#1a1c20] shadow-panel">
      <div class="flex items-center justify-between border-b border-[#282b32] px-4 py-3">
        <h2 class="text-xs font-black uppercase tracking-[0.24em] text-slate-300">Keranjang Kasir</h2>
        <span class="rounded-full bg-[#ffb300]/10 px-2.5 py-1 text-xs font-black text-[#ffb300]"><?= (int) $cart_count ?> unit</span>
      </div>

      <?php if (empty($cart['items'])): ?>
        <div class="px-6 py-12 text-center">
          <div class="mx-auto grid h-12 w-12 place-items-center rounded-full border border-[#282b32] text-slate-600"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="h-6 w-6"><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/><path d="M3 4h2l2.6 11h10.8L21 7H6"/></svg></div>
          <div class="mt-3 text-sm font-bold text-slate-300">Keranjang kosong</div>
          <div class="mt-1 text-xs text-slate-500">Pilih produk lalu tambahkan ukuran.</div>
        </div>
      <?php else: ?>
        <div class="max-h-[38vh] space-y-2 overflow-y-auto px-4 py-3">
          <?php foreach ($cart['items'] as $line): ?>
            <?php $line_img = $img_url($line->product->image); ?>
            <div class="rounded-lg border border-[#282b32] bg-[#22252b] p-3">
              <div class="flex gap-3">
                <div class="h-14 w-14 shrink-0 overflow-hidden rounded-md bg-[#111317]">
                  <?php if ($line_img): ?><img src="<?= html_escape($line_img) ?>" alt="" class="h-full w-full object-cover"><?php endif; ?>
                </div>
                <div class="min-w-0 flex-1">
                  <div class="truncate text-xs font-bold text-slate-100"><?= html_escape($line->product->name) ?></div>
                  <div class="mt-0.5 font-mono text-[10px] text-[#ffb300]"><?= html_escape($line->product->sku) ?> &middot; <?= html_escape($line->size) ?></div>
                  <div class="mt-1 text-xs font-black text-slate-200"><?= rupiah($line->subtotal) ?></div>
                </div>
              </div>
              <div class="mt-3 flex items-center gap-2">
                <?= form_open('pos/ubah', array('class' => 'flex flex-1 items-center gap-1')) ?>
                  <?= form_hidden('key', $line->key) ?>
                  <?= form_hidden('q', $filters['q']) ?>
                  <?= form_hidden('kategori', $filters['category_id']) ?>
                  <button type="button" data-qty-step="-1" class="grid h-8 w-8 place-items-center rounded-md border border-[#282b32] bg-[#111317] text-sm font-bold text-slate-300 hover:bg-[#e5252a] hover:text-white">&minus;</button>
                  <input type="number" data-qty-input name="qty" value="<?= (int) $line->qty ?>" min="0" max="<?= (int) $line->size_stock ?>" class="h-8 w-12 rounded-md border border-[#282b32] bg-[#111317] px-1 text-center text-xs font-bold text-slate-100 outline-none focus:border-[#e5252a]/70">
                  <button type="button" data-qty-step="1" class="grid h-8 w-8 place-items-center rounded-md border border-[#282b32] bg-[#111317] text-sm font-bold text-slate-300 hover:bg-[#e5252a] hover:text-white">+</button>
                  <button type="submit" class="h-8 rounded-md border border-[#282b32] px-2 text-[10px] font-bold text-slate-400 hover:text-slate-100">Set</button>
                <?= form_close() ?>
                <?= form_open('pos/hapus') ?>
                  <?= form_hidden('key', $line->key) ?>
                  <?= form_hidden('q', $filters['q']) ?>
                  <?= form_hidden('kategori', $filters['category_id']) ?>
                  <button type="submit" class="grid h-8 w-8 place-items-center rounded-md border border-[#ef4444]/40 text-[#ef4444] hover:bg-[#ef4444]/10" title="Hapus">&times;</button>
                <?= form_close() ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?= form_open('pos/kosongkan') ?>
        <?= form_hidden('q', $filters['q']) ?>
        <?= form_hidden('kategori', $filters['category_id']) ?>
        <button type="submit" class="w-full border-t border-[#282b32] py-2.5 text-[11px] font-bold text-slate-500 transition hover:bg-[#ef4444]/5 hover:text-[#ef4444]">Kosongkan keranjang</button>
      <?= form_close() ?>

      <div class="border-t border-[#282b32] bg-[#111317] px-4 py-4">
        <div class="text-[10px] font-black uppercase tracking-[0.24em] text-slate-500">Total Tagihan</div>
        <div class="mt-1 text-3xl font-black tracking-tight text-[#ffb300]"><?= rupiah($cart['total']) ?></div>
      </div>
    </div>

    <?= form_open('pos/checkout', array('id' => 'checkout-form', 'class' => 'mt-4')) ?>
      <?= form_hidden('q', $filters['q']) ?>
      <?= form_hidden('kategori', $filters['category_id']) ?>
      <?= form_hidden('user_id', '') ?>
      <div class="rounded-xl border border-[#282b32] bg-[#1a1c20] p-4 shadow-panel">
        <div class="mb-3 flex items-center justify-between">
          <h3 class="text-xs font-black uppercase tracking-[0.24em] text-slate-300">Data Transaksi</h3>
          <span class="rounded-full border border-[#10b981]/40 bg-[#10b981]/10 px-2 py-1 text-[10px] font-black text-[#10b981]">KUPON MEMBER10 AKTIF</span>
        </div>
        <div class="rounded-lg border border-[#10b981]/30 bg-[#10b981]/5 p-3">
          <label class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-slate-500">Cari Member (HP / username / nama)</label>
          <div class="flex gap-2">
            <input id="member-q" type="text" placeholder="081310000010" class="min-w-0 flex-1 rounded-md border border-[#282b32] bg-[#111317] px-3 py-2 text-sm text-slate-100 outline-none placeholder:text-slate-600 focus:border-[#10b981]/70">
            <button type="button" id="member-search" class="rounded-md border border-[#10b981]/50 px-3 py-2 text-xs font-black text-[#10b981] hover:bg-[#10b981]/10">Cari</button>
          </div>
          <div id="member-status" class="mt-2 text-[11px] text-slate-500">Transaksi tanpa member tetap diperbolehkan.</div>
        </div>
        <div class="mt-3 grid grid-cols-2 gap-3">
          <div>
            <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-slate-500">Nama Pelanggan</label>
            <input id="customer-name" type="text" name="customer_name" value="Pelanggan Kasir" required class="w-full rounded-md border border-[#282b32] bg-[#111317] px-3 py-2.5 text-sm text-slate-100 outline-none focus:border-[#e5252a]/70">
          </div>
          <div>
            <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-slate-500">No. HP / WhatsApp</label>
            <input id="customer-phone" type="text" name="phone" value="081200000000" required class="w-full rounded-md border border-[#282b32] bg-[#111317] px-3 py-2.5 text-sm text-slate-100 outline-none focus:border-[#e5252a]/70">
          </div>
        </div>
        <div class="mt-3">
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-slate-500">Jenis Pesanan</label>
          <select name="order_type" class="w-full rounded-md border border-[#282b32] bg-[#111317] px-3 py-2.5 text-sm text-slate-100 outline-none focus:border-[#e5252a]/70">
            <option value="instore">Beli di Toko (Kasir)</option>
            <option value="pickup">Ambil di Toko</option>
            <option value="delivery">Dikirim</option>
          </select>
        </div>
        <div class="mt-3">
          <label class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-slate-500">Metode Pembayaran</label>
          <div class="grid grid-cols-2 gap-2">
            <label class="flex cursor-pointer items-center justify-center gap-2 rounded-md border border-[#e5252a] bg-[#e5252a]/10 py-2.5 text-xs font-bold text-white">
              <input type="radio" name="payment_method" value="kasir" checked class="accent-[#e5252a]"> Tunai / Kasir
            </label>
            <label class="flex cursor-pointer items-center justify-center gap-2 rounded-md border border-[#282b32] bg-[#22252b] py-2.5 text-xs font-bold text-slate-400 hover:text-slate-100">
              <input type="radio" name="payment_method" value="qris" class="accent-[#e5252a]"> QRIS
            </label>
          </div>
        </div>
        <div class="mt-3 grid grid-cols-2 gap-3">
          <input type="text" name="address" placeholder="Alamat (delivery)" class="rounded-md border border-[#282b32] bg-[#111317] px-3 py-2.5 text-sm text-slate-100 outline-none placeholder:text-slate-600 focus:border-[#e5252a]/70">
          <input type="text" name="notes" placeholder="Catatan kasir" class="rounded-md border border-[#282b32] bg-[#111317] px-3 py-2.5 text-sm text-slate-100 outline-none placeholder:text-slate-600 focus:border-[#e5252a]/70">
        </div>
        <button type="button" id="open-bayar" <?= empty($cart['items']) ? 'disabled' : '' ?> class="mt-4 w-full rounded-lg bg-[#e5252a] py-3.5 text-sm font-black text-white shadow-glow transition hover:bg-[#d01e23] disabled:cursor-not-allowed disabled:bg-[#282b32] disabled:text-slate-500 disabled:shadow-none">Bayar Sekarang (F9)</button>
      </div>

      <?php $this->load->view('pos/bayar', array('cart' => $cart, 'pos_invoice' => $pos_invoice)); ?>
    <?= form_close() ?>
  </aside>
</div>

<script>
  const memberEndpoint = <?= $json(site_url('pelanggan/cari_member_ajax')) ?>;
  const memberQuery = document.getElementById('member-q');
  const memberStatus = document.getElementById('member-status');
  const checkoutForm = document.getElementById('checkout-form');
  const bayarModal = document.getElementById('bayar-modal');
  const openBayar = document.getElementById('open-bayar');

  async function cariMember() {
    const q = memberQuery.value.trim();
    if (!q) {
      memberStatus.textContent = 'Masukkan nomor HP, username, atau nama member.';
      return;
    }
    memberStatus.textContent = 'Mencari member...';
    try {
      const response = await fetch(memberEndpoint + '?q=' + encodeURIComponent(q));
      const result = await response.json();
      if (!result.found) {
        memberStatus.textContent = result.message || 'Member tidak ditemukan.';
        return;
      }
      const member = result.member;
      document.getElementById('customer-name').value = member.name;
      document.getElementById('customer-phone').value = member.phone;
      document.querySelector('input[name="user_id"]').value = member.id;
      memberStatus.textContent = member.name + ' · ' + member.tier + ' · ' + member.points + ' poin';
      memberStatus.className = 'mt-2 text-[11px] font-bold text-[#10b981]';
    } catch (error) {
      memberStatus.textContent = 'Gagal menghubungi layanan member.';
      memberStatus.className = 'mt-2 text-[11px] font-bold text-[#ef4444]';
    }
  }

  document.getElementById('member-search').addEventListener('click', cariMember);
  memberQuery.addEventListener('keydown', function (event) {
    if (event.key === 'Enter') { event.preventDefault(); cariMember(); }
  });

  document.querySelectorAll('[data-qty-step]').forEach(function (button) {
    button.addEventListener('click', function () {
      const form = button.closest('form');
      const input = form.querySelector('[data-qty-input]');
      const next = Math.max(0, Math.min(Number(input.max || 99), Number(input.value) + Number(button.dataset.qtyStep)));
      input.value = next;
      form.submit();
    });
  });

  function showBayar() {
    if (!openBayar || openBayar.disabled || !bayarModal) return;
    bayarModal.classList.remove('hidden');
    bayarModal.classList.add('flex');
    const nominal = document.getElementById('nominal-bayar');
    if (nominal) nominal.focus();
  }
  function closeBayar() {
    if (!bayarModal) return;
    bayarModal.classList.add('hidden');
    bayarModal.classList.remove('flex');
  }
  if (openBayar) openBayar.addEventListener('click', showBayar);
  document.querySelectorAll('[data-close-bayar]').forEach(function (button) { button.addEventListener('click', closeBayar); });
  document.addEventListener('keydown', function (event) {
    if (event.key === 'F9') { event.preventDefault(); showBayar(); }
    if (event.key === 'Escape') closeBayar();
  });
</script>
<?php
$this->load->view('obsidian/shell_close');
