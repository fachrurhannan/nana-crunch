<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <div class="mb-2 flex items-center gap-2"><span class="rounded border border-[#e5252a]/40 bg-[#e5252a]/15 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide text-[#ff5a5f]">Katalog Utama</span><span class="text-[11px] text-slate-500">Panel Admin</span></div>
    <h1 class="text-2xl font-black tracking-tight text-white">Edit Kategori</h1>
    <p class="mt-1 text-xs text-slate-500">Ubah nama atau ikon kategori.</p>
  </div>
  <div class="flex flex-wrap items-center gap-2"></div>
</div>
<?php $__errs = validation_errors('<div>', '</div>'); if ($__errs !== '' || !empty($upload_error) || !empty($pw_error)): ?>
<div class="mb-4 rounded-xl border border-[#e5252a]/40 bg-[#e5252a]/10 px-4 py-3 text-xs font-semibold text-[#ff8a8e]"><?= $__errs ?><?= !empty($upload_error) ? html_escape($upload_error) : '' ?><?= !empty($pw_error) ? html_escape($pw_error) : '' ?></div>
<?php endif; ?>
<div class="rounded-2xl border border-[#282b32] bg-[#111317] max-w-md p-6">
  <?= form_open('admin/kategori/edit/'.$cat->id, array('class' => 'space-y-4')) ?>
    <div><label class="mb-1.5 block text-[11px] font-bold uppercase tracking-wide text-slate-500">Nama</label><input type="text" name="name" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none transition placeholder:text-slate-600 focus:border-[#e5252a]/70 focus:ring-2 focus:ring-[#e5252a]/10" value="<?= set_value('name', $cat->name) ?>" required></div>
    <div><label class="mb-1.5 block text-[11px] font-bold uppercase tracking-wide text-slate-500">Ikon</label><input type="text" name="icon" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none transition placeholder:text-slate-600 focus:border-[#e5252a]/70 focus:ring-2 focus:ring-[#e5252a]/10" value="<?= set_value('icon', $cat->icon) ?>"></div>
    <div class="flex gap-2"><button class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white shadow-glow transition hover:bg-[#d01e23]">Simpan</button><a href="<?= site_url('admin/kategori') ?>" class="inline-flex h-10 items-center justify-center gap-2 rounded-xl border border-[#282b32] bg-[#1a1c20] px-4 text-xs font-bold text-slate-300 transition hover:bg-[#22252b] hover:text-white">Batal</a></div>
  <?= form_close() ?>
</div>
