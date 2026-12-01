<?php
$active = 'pengguna';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$json = function ($value) {
    return json_encode($value, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
};
$role_meta = array(
    'admin'    => array('Owner', 'bg-[#ffb300]/15 text-[#ffb300]'),
    'manager'  => array('Kepala Toko', 'bg-sky-400/15 text-sky-300'),
    'kasir'    => array('Kasir', 'bg-violet-400/15 text-violet-300'),
    'gudang'   => array('Gudang', 'bg-[#10b981]/15 text-[#10b981]'),
    'customer' => array('Member', 'bg-[#282b32] text-slate-400'),
);
$role_label = function ($role) use ($role_meta) {
    return isset($role_meta[$role]) ? $role_meta[$role] : array(ucwords(str_replace('_', ' ', $role)), 'bg-[#282b32] text-slate-400');
};
$active_users = 0;
$staff_count = 0;
foreach ($users as $u) {
    if ((int) $u->is_active === 1) $active_users++;
    if ($u->role !== 'customer') $staff_count++;
}
?>
<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Akses & Wewenang</h1>
    <p class="mt-1 text-xs text-slate-500">Kelola staf, matriks izin per peran, dan batas diskon kasir.</p>
  </div>
  <div class="rounded-lg border border-[#282b32] bg-[#1a1c20] px-4 py-2 text-[11px] text-slate-500">
    Peran aktif: <span class="font-bold text-[#ffb300]">Owner · Kepala Toko · Kasir · Gudang</span>
  </div>
</div>

<?php if ($flash): ?>
  <div class="mb-4 rounded-lg border border-[#10b981]/40 bg-[#10b981]/10 px-4 py-3 text-sm text-emerald-300"><?= html_escape($flash) ?></div>
<?php endif; ?>

<div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
  <div class="rounded-xl border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Total Pengguna</div>
    <div class="mt-2 text-2xl font-black text-slate-100"><?= count($users) ?></div>
  </div>
  <div class="rounded-xl border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Staf Aktif</div>
    <div class="mt-2 text-2xl font-black text-[#10b981]"><?= (int) $active_users ?> <span class="text-sm font-bold text-slate-500">/ <?= (int) $staff_count ?> staf</span></div>
  </div>
  <div class="rounded-xl border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Batas Diskon Kasir</div>
    <div class="mt-2 text-2xl font-black text-[#ffb300]"><?= (int) $max_discount ?>%</div>
  </div>
</div>

<section class="mt-5 rounded-xl border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
  <div class="mb-4 flex items-center justify-between">
    <div>
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Direktori Karyawan</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Termasuk akun member untuk referensi.</p>
    </div>
    <span class="text-[11px] text-slate-500"><?= count($users) ?> pengguna</span>
  </div>
  <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
    <?php foreach ($users as $u): ?>
      <?php $meta = $role_label($u->role); ?>
      <div data-user-id="<?= (int) $u->id ?>" data-active="<?= (int) $u->is_active ?>" class="rounded-lg border border-[#282b32] bg-[#111317] p-4 transition hover:border-[#e5252a]/40">
        <div class="flex items-start gap-3">
          <div class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-[#22252b] text-xs font-black text-[#ffb300]"><?= html_escape(strtoupper(substr($u->name, 0, 2))) ?></div>
          <div class="min-w-0 flex-1">
            <div class="truncate text-sm font-bold text-slate-100"><?= html_escape($u->name) ?></div>
            <div class="truncate text-[11px] text-slate-500">@<?= html_escape($u->username) ?> &middot; <?= html_escape($u->email) ?></div>
          </div>
          <span class="rounded-md px-2 py-1 text-[10px] font-black <?= $meta[1] ?>"><?= html_escape($meta[0]) ?></span>
        </div>
        <div class="mt-4 flex items-center justify-between gap-2 border-t border-[#282b32] pt-3">
          <div class="text-[11px] text-slate-500">Login: <?= $u->last_login ? date('d/m H:i', strtotime($u->last_login)) : '-' ?></div>
          <button type="button" data-toggle-status class="rounded-md px-3 py-1.5 text-[11px] font-black transition <?= (int) $u->is_active === 1 ? 'bg-[#10b981]/10 text-[#10b981] hover:bg-[#10b981]/20' : 'bg-[#ef4444]/10 text-[#ef4444] hover:bg-[#ef4444]/20' ?>" <?= (int) $u->id === (int) $me_id ? 'disabled title="Akun sendiri"' : '' ?>>
            <?= (int) $u->is_active === 1 ? 'AKTIF' : 'NONAKTIF' ?>
          </button>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,2fr)_minmax(320px,1fr)]">
  <section class="overflow-hidden rounded-xl border border-[#282b32] bg-[#1a1c20] shadow-panel">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Matriks Izin per Peran</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Centang = diizinkan. Owner memiliki akses penuh.</p>
    </div>
    <div class="max-h-[70vh] overflow-auto">
      <table class="w-full text-left text-xs">
        <thead class="sticky top-0 z-10 bg-[#111317] text-[10px] font-black uppercase tracking-wider text-slate-500">
          <tr>
            <th class="px-4 py-3">Izin</th>
            <?php foreach ($roles as $role): ?>
              <?php $meta = $role_label($role); ?>
              <th class="px-3 py-3 text-center"><span class="rounded-md px-2 py-1 <?= $meta[1] ?>"><?= html_escape($meta[0]) ?></span></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody class="divide-y divide-[#282b32]">
          <?php foreach ($permissions as $permission): ?>
            <tr class="transition hover:bg-[#22252b]">
              <td class="px-4 py-2.5 font-mono text-slate-300"><?= html_escape($permission) ?></td>
              <?php foreach ($roles as $role): ?>
                <?php $checked = !empty($matrix[$role][$permission]); ?>
                <td class="px-3 py-2.5 text-center">
                  <input type="checkbox" data-permission="<?= html_escape($permission) ?>" data-role="<?= $role ?>" <?= $checked ? 'checked' : '' ?> <?= $role === 'admin' ? 'disabled title="Akses penuh bawaan"' : '' ?> class="h-4 w-4 cursor-pointer accent-[#ffb300] disabled:cursor-not-allowed disabled:opacity-50">
                </td>
              <?php endforeach; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>

  <div class="space-y-5">
    <section class="rounded-xl border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Batas Diskon Kasir</h2>
      <p class="mt-1 text-xs text-slate-500">Diskon di atas batas ini memerlukan persetujuan Kepala Toko.</p>
      <form id="discount-form" class="mt-4">
        <label class="mb-1.5 block text-[10px] font-black uppercase tracking-widest text-slate-500">Maksimal diskon (%)</label>
        <div class="flex gap-2">
          <input id="max-discount" type="number" min="0" max="100" value="<?= (int) $max_discount ?>" class="min-w-0 flex-1 rounded-md border border-[#282b32] bg-[#111317] px-3 py-2.5 text-sm font-bold text-slate-100 outline-none focus:border-[#e5252a]/70">
          <button type="submit" class="rounded-md bg-[#e5252a] px-4 text-xs font-black text-white transition hover:bg-[#d01e23]">Simpan</button>
        </div>
      </form>
    </section>

    <section class="rounded-xl border border-[#ffb300]/30 bg-gradient-to-br from-[#1a1c20] to-[#211d13] p-5 shadow-panel">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Ringkasan Peran</h2>
      <div class="mt-4 space-y-3">
        <?php foreach (array('admin', 'manager', 'kasir', 'gudang') as $role): ?>
          <?php $meta = $role_label($role); $total = 0; foreach ($users as $u) { if ($u->role === $role) $total++; } ?>
          <div class="flex items-center justify-between rounded-md border border-[#282b32] bg-[#111317] px-3 py-2.5">
            <span class="text-xs font-bold <?= $meta[1] ?>"><?= html_escape($meta[0]) ?></span>
            <span class="text-sm font-black text-slate-100"><?= (int) $total ?> akun</span>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="mt-4 rounded-lg border border-[#282b32] bg-[#111317] p-3 text-[11px] leading-5 text-slate-500">
        Kredensial awal: <span class="font-mono text-[#ffb300]">admin/admin123</span>, <span class="font-mono text-[#ffb300]">manager/manager123</span>, <span class="font-mono text-[#ffb300]">kasir/kasir123</span>.
      </div>
    </section>
  </div>
</div>

<div id="toast" class="fixed bottom-5 right-5 z-[80] hidden max-w-sm rounded-lg border border-[#10b981]/40 bg-[#12241d] px-4 py-3 text-sm text-emerald-300 shadow-panel"></div>

<script>
  const csrfName = <?= $json($csrf_name) ?>;
  const csrfHash = <?= $json($csrf_hash) ?>;
  const toast = document.getElementById('toast');
  const endpoints = {
    status: <?= $json(site_url('pengguna/toggle_status')) ?>,
    permission: <?= $json(site_url('pengguna/simpan_permission')) ?>,
    discount: <?= $json(site_url('pengguna/simpan_diskon')) ?>
  };

  function showToast(message, danger) {
    toast.textContent = message;
    toast.className = 'fixed bottom-5 right-5 z-[80] max-w-sm rounded-lg border px-4 py-3 text-sm shadow-panel ' + (danger ? 'border-[#ef4444]/40 bg-[#2a1518] text-red-300' : 'border-[#10b981]/40 bg-[#12241d] text-emerald-300');
    toast.classList.remove('hidden');
    setTimeout(function () { toast.classList.add('hidden'); }, 3200);
  }

  async function post(url, data) {
    const body = new URLSearchParams();
    body.append(csrfName, csrfHash);
    Object.keys(data).forEach(function (key) { body.append(key, data[key]); });
    const response = await fetch(url, { method: 'POST', body: body, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
    return response.json();
  }

  document.querySelectorAll('[data-toggle-status]').forEach(function (button) {
    button.addEventListener('click', async function () {
      const card = button.closest('[data-user-id]');
      try {
        const result = await post(endpoints.status, { id: card.dataset.userId });
        if (!result.ok) throw new Error(result.message);
        card.dataset.active = String(result.is_active);
        button.textContent = result.is_active ? 'AKTIF' : 'NONAKTIF';
        button.className = 'rounded-md px-3 py-1.5 text-[11px] font-black transition ' + (result.is_active ? 'bg-[#10b981]/10 text-[#10b981] hover:bg-[#10b981]/20' : 'bg-[#ef4444]/10 text-[#ef4444] hover:bg-[#ef4444]/20');
        showToast(result.message, false);
      } catch (error) {
        showToast(error.message || 'Gagal memperbarui status.', true);
      }
    });
  });

  document.querySelectorAll('[data-permission]').forEach(function (checkbox) {
    checkbox.addEventListener('change', async function () {
      try {
        const result = await post(endpoints.permission, {
          role: checkbox.dataset.role,
          permission: checkbox.dataset.permission,
          allowed: checkbox.checked ? 1 : 0
        });
        if (!result.ok) throw new Error(result.message);
        showToast(result.message, false);
      } catch (error) {
        checkbox.checked = !checkbox.checked;
        showToast(error.message || 'Gagal memperbarui izin.', true);
      }
    });
  });

  document.getElementById('discount-form').addEventListener('submit', async function (event) {
    event.preventDefault();
    try {
      const result = await post(endpoints.discount, { max_discount: document.getElementById('max-discount').value });
      if (!result.ok) throw new Error(result.message);
      showToast(result.message, false);
    } catch (error) {
      showToast(error.message || 'Gagal menyimpan batas diskon.', true);
    }
  });
</script>
<?php $this->load->view('obsidian/shell_close'); ?>
