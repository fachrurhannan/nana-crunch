<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <div class="mb-2 flex items-center gap-2"><span class="rounded border border-[#e5252a]/40 bg-[#e5252a]/15 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide text-[#ff5a5f]">Katalog Utama</span><span class="text-[11px] text-slate-500">Panel Admin</span></div>
    <h1 class="text-2xl font-black tracking-tight text-white">Kategori</h1>
    <p class="mt-1 text-xs text-slate-500">Kelompokkan produk agar mudah dicari pembeli.</p>
  </div>
  <div class="flex flex-wrap items-center gap-2"></div>
</div>
<?php $__errs = validation_errors('<div>', '</div>'); if ($__errs !== '' || !empty($upload_error) || !empty($pw_error)): ?>
<div class="mb-4 rounded-xl border border-[#e5252a]/40 bg-[#e5252a]/10 px-4 py-3 text-xs font-semibold text-[#ff8a8e]"><?= $__errs ?><?= !empty($upload_error) ? html_escape($upload_error) : '' ?><?= !empty($pw_error) ? html_escape($pw_error) : '' ?></div>
<?php endif; ?>
<div class="grid gap-4 lg:grid-cols-3">
  <section class="rounded-2xl border border-[#282b32] bg-[#111317] h-fit p-5">
    <h2 class="mb-4 text-sm font-extrabold text-white">Tambah Kategori</h2>
    <?= form_open('admin/kategori', array('class' => 'space-y-4')) ?>
      <div><label class="mb-1.5 block text-[11px] font-bold uppercase tracking-wide text-slate-500">Nama</label><input type="text" name="name" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none transition placeholder:text-slate-600 focus:border-[#e5252a]/70 focus:ring-2 focus:ring-[#e5252a]/10" value="<?= set_value('name') ?>" required></div>
      <div><label class="mb-1.5 block text-[11px] font-bold uppercase tracking-wide text-slate-500">Ikon (nama Bootstrap Icons)</label><input type="text" name="icon" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none transition placeholder:text-slate-600 focus:border-[#e5252a]/70 focus:ring-2 focus:ring-[#e5252a]/10" value="<?= set_value('icon', 'bi-bag') ?>" placeholder="bi-bag"></div>
      <button class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white shadow-glow transition hover:bg-[#d01e23] w-full">Simpan Kategori</button>
    <?= form_close() ?>
  </section>
  <section class="rounded-2xl border border-[#282b32] bg-[#111317] overflow-hidden lg:col-span-2">
    <table class="w-full text-left text-xs">
      <thead class="border-b border-[#282b32] bg-[#0c0e12]/60"><tr><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Kategori</th><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500 text-center">Produk aktif</th><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500"></th></tr></thead>
      <tbody class="divide-y divide-[#282b32]">
      <?php foreach ($categories as $c): ?>
        <tr class="hover:bg-[#1a1c20]/60">
          <td class="px-4 py-3 font-extrabold text-slate-100"><?= html_escape($c->name) ?> <span class="ml-1 text-[10px] font-medium text-slate-600"><?= html_escape($c->icon) ?></span></td>
          <td class="px-4 py-3 text-center text-slate-300"><?= (int) $c->total_produk ?></td>
          <td class="px-4 py-3"><div class="flex justify-end gap-2">
            <a href="<?= site_url('admin/kategori/edit/'.$c->id) ?>" class="inline-flex h-10 items-center justify-center gap-2 rounded-xl border border-[#282b32] bg-[#1a1c20] px-4 text-xs font-bold text-slate-300 transition hover:bg-[#22252b] hover:text-white !h-8 !px-3">Edit</a>
            <?= form_open('admin/kategori/hapus/'.$c->id, array('onsubmit' => "return confirm('Hapus kategori ini?')")) ?><button class="inline-flex h-8 items-center rounded-xl border border-[#e5252a]/40 px-3 text-xs font-bold text-[#ff5a5f] hover:bg-[#e5252a]/10">Hapus</button><?= form_close() ?>
          </div></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </section>
</div>
