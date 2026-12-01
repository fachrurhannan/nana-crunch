<style>
  .thermal-paper {
    clip-path: polygon(0 8px, 5% 0, 10% 8px, 15% 0, 20% 8px, 25% 0, 30% 8px, 35% 0, 40% 8px, 45% 0, 50% 8px, 55% 0, 60% 8px, 65% 0, 70% 8px, 75% 0, 80% 8px, 85% 0, 90% 8px, 95% 0, 100% 8px, 100% calc(100% - 8px), 95% 100%, 90% calc(100% - 8px), 85% 100%, 80% calc(100% - 8px), 75% 100%, 70% calc(100% - 8px), 65% 100%, 60% calc(100% - 8px), 55% 100%, 50% calc(100% - 8px), 45% 100%, 40% calc(100% - 8px), 35% 100%, 30% calc(100% - 8px), 25% 100%, 20% calc(100% - 8px), 15% 100%, 10% calc(100% - 8px), 5% 100%, 0 calc(100% - 8px));
  }
</style>

<div id="bayar-modal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-black/75 p-4 backdrop-blur-sm">
  <div class="max-h-[92vh] w-full max-w-5xl overflow-y-auto rounded-xl border border-[#282b32] bg-[#1a1c20] shadow-panel">
    <div class="flex items-center justify-between border-b border-[#282b32] px-5 py-4">
      <div>
        <h3 class="text-sm font-black uppercase tracking-[0.24em] text-slate-100">Pembayaran & Preview Struk</h3>
        <p class="mt-0.5 text-xs text-slate-500">Konfirmasi nominal, lalu cetak struk thermal.</p>
      </div>
      <button type="button" data-close-bayar class="grid h-8 w-8 place-items-center rounded-md border border-[#282b32] text-slate-500 hover:bg-[#22252b] hover:text-slate-100">&times;</button>
    </div>

    <div class="grid grid-cols-1 gap-5 p-5 lg:grid-cols-[minmax(0,1fr)_320px]">
      <div class="space-y-4">
        <div class="rounded-lg border border-[#282b32] bg-[#111317] p-4">
          <div class="text-[10px] font-black uppercase tracking-[0.24em] text-slate-500">Total Tagihan</div>
          <div class="mt-1 text-4xl font-black tracking-tight text-[#ffb300]"><?= rupiah($cart['total']) ?></div>
        </div>
        <div class="rounded-lg border border-[#282b32] bg-[#111317] p-4">
          <label class="mb-2 block text-[10px] font-black uppercase tracking-[0.24em] text-slate-500">Nominal Uang Diterima</label>
          <input id="nominal-bayar" name="cash_amount" type="number" min="0" step="1000" value="<?= (int) $cart['total'] ?>" class="w-full rounded-md border border-[#282b32] bg-[#1a1c20] px-4 py-3 text-xl font-black text-slate-100 outline-none focus:border-[#e5252a]/70">
          <div class="mt-3 flex flex-wrap gap-2">
            <button type="button" data-cash="exact" class="rounded-full border border-[#10b981]/50 bg-[#10b981]/10 px-3 py-1.5 text-xs font-bold text-[#10b981]">Uang Pas</button>
            <button type="button" data-cash="50000" class="rounded-full border border-[#282b32] bg-[#22252b] px-3 py-1.5 text-xs font-bold text-slate-400 hover:text-slate-100">50.000</button>
            <button type="button" data-cash="100000" class="rounded-full border border-[#282b32] bg-[#22252b] px-3 py-1.5 text-xs font-bold text-slate-400 hover:text-slate-100">100.000</button>
            <button type="button" data-cash="200000" class="rounded-full border border-[#282b32] bg-[#22252b] px-3 py-1.5 text-xs font-bold text-slate-400 hover:text-slate-100">200.000</button>
          </div>
        </div>
        <div class="rounded-lg border border-[#10b981]/40 bg-[#10b981]/10 p-4 shadow-[0_0_28px_rgba(16,185,129,.16)]">
          <div class="text-[10px] font-black uppercase tracking-[0.24em] text-[#10b981]">Kembalian</div>
          <div id="kembalian" class="mt-1 text-3xl font-black text-[#10b981]">Rp 0</div>
        </div>
        <button type="submit" class="w-full rounded-lg bg-[#e5252a] py-3.5 text-sm font-black text-white shadow-glow transition hover:bg-[#d01e23]">Konfirmasi Bayar (F9)</button>
      </div>

      <div>
        <div class="mb-2 text-[10px] font-black uppercase tracking-[0.24em] text-slate-500">Preview Kertas Thermal 58mm</div>
        <div class="thermal-paper mx-auto w-[248px] bg-white px-4 py-5 font-['Courier_New',Courier,monospace] text-[10px] leading-[1.35] text-black shadow-panel">
          <div class="text-center text-sm font-black uppercase tracking-wider"><?= html_escape(site('name')) ?></div>
          <div class="text-center"><?= html_escape(site('tagline')) ?></div>
          <div class="my-2 border-t border-dashed border-black"></div>
          <div class="text-center font-black">*<?= html_escape(!empty($pos_invoice) ? $pos_invoice : 'INV-XXXX') ?>*</div>
          <div class="mt-2 space-y-1">
            <?php foreach ($cart['items'] as $line): ?>
              <div class="flex justify-between gap-2">
                <span class="truncate"><?= html_escape($line->product->name) ?> (<?= html_escape($line->size) ?>)</span>
                <span class="shrink-0"><?= (int) $line->qty ?>x</span>
              </div>
            <?php endforeach; ?>
          </div>
          <div class="my-2 border-t border-dashed border-black"></div>
          <div class="flex justify-between font-black"><span>TOTAL</span><span><?= rupiah($cart['total']) ?></span></div>
          <div class="my-2 border-t-2 border-double border-black"></div>
          <div class="text-center">*<?= html_escape(!empty($pos_invoice) ? $pos_invoice : 'INV-XXXX') ?>*</div>
          <div class="mt-2 text-center">Terima kasih!</div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  const bayarTotal = <?= (int) $cart['total'] ?>;
  const nominalInput = document.getElementById('nominal-bayar');
  const kembalianText = document.getElementById('kembalian');
  function updateKembalian() {
    const nominal = Number(nominalInput.value || 0);
    const value = Math.max(0, nominal - bayarTotal);
    kembalianText.textContent = 'Rp ' + value.toLocaleString('id-ID');
  }
  nominalInput.addEventListener('input', updateKembalian);
  document.querySelectorAll('[data-cash]').forEach(function (button) {
    button.addEventListener('click', function () {
      const mode = button.dataset.cash;
      nominalInput.value = mode === 'exact' ? bayarTotal : Math.max(bayarTotal, Number(mode));
      updateKembalian();
    });
  });
  updateKembalian();
</script>
