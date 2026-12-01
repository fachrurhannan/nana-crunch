<?php
$current_key = strtolower(trim((string) (isset($active) ? $active : $this->uri->segment(1))));
$current_map = array(
    'admin' => 'overview',
    'admin_dashboard' => 'overview',
    'admin_produk' => 'produk',
    'admin_kategori' => 'kategori',
    'admin_pesanan' => 'pesanan',
    'produk' => 'stok',
    'pos' => 'pos',
    'opname' => 'opname',
    'laporan' => 'laporan',
    'pelanggan' => 'promo',
    'riwayat' => 'riwayat',
    'pengguna' => 'akses',
);
if (empty($admin_area) && isset($current_map[$current_key])) {
    $current_key = $current_map[$current_key];
}
$staff_name = trim((string) $this->session->userdata('staff_name'));
if ($staff_name === '') {
    $staff_name = 'Staf';
}
$staff_role = strtolower(trim((string) $this->session->userdata('staff_role')));
$role_labels = array('admin' => 'Store Head', 'manager' => 'Store Manager', 'kasir' => 'Cashier', 'gudang' => 'Warehouse Staff');
$role_text = isset($role_labels[$staff_role]) ? $role_labels[$staff_role] : 'Staff';
$initials = strtoupper(substr($staff_name, 0, 1));
if (strpos($staff_name, ' ') !== FALSE) {
    $parts = explode(' ', $staff_name);
    $initials = strtoupper(substr($parts[0], 0, 1).substr($parts[count($parts) - 1], 0, 1));
}
$nav_items = array(
    array('overview', 'Overview', site_url('admin'), '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>'),
    array('produk', 'Produk', site_url('admin/produk'), '<path d="M8 3h8l3 4-2 3v11H7V10L5 7l3-4Z"/><path d="M7 10h10"/>'),
    array('pesanan', 'Pesanan', site_url('admin/pesanan'), '<path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3Z"/><path d="M9 8h6M9 12h6"/>'),
    array('kategori', 'Kategori', site_url('admin/kategori'), '<path d="M4 6h16M4 12h16M4 18h10"/>'),
    array('pos', 'Kasir', site_url('pos'), '<circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/><path d="M3 4h2l2.6 11h10.8L21 7H6"/>'),
    array('stok', 'Stok', site_url('produk'), '<path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 8 9 5 9-5"/><path d="M3 8v8l9 5 9-5V8"/>'),
    array('opname', 'Opname', site_url('opname'), '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1"/><path d="M9 10h6M9 14h6M9 18h3"/>'),
    array('laporan', 'Laporan', site_url('laporan'), '<path d="M4 20V10m5 10V4m5 16v-7m5 7V8"/>'),
    array('promo', 'Promo', site_url('pelanggan'), '<path d="M20 12 12 20 4 12V4h8l8 8Z"/><circle cx="8.5" cy="8.5" r="1.2"/>'),
    array('riwayat', 'Riwayat', site_url('riwayat'), '<path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l4 2"/>'),
    array('akses', 'Akses', site_url('pengguna'), '<circle cx="9" cy="8" r="3"/><path d="M3 20c0-3.3 2.7-5 6-5s6 1.7 6 5"/><path d="M17 8h4M19 6v4"/>'),
);
$nav_permission = array(
    'overview' => 'admin.only',
    'produk'   => 'admin.only',
    'pesanan'  => 'admin.only',
    'kategori' => 'admin.only',
    'pos'      => 'kasir.access',
    'stok'     => NULL,
    'opname'   => 'opname.manage',
    'laporan'  => 'laporan.view',
    'promo'    => 'pelanggan.manage',
    'riwayat'  => 'riwayat.manage',
    'akses'    => 'pengguna.manage',
);
$nav_items = array_values(array_filter($nav_items, function ($item) use ($nav_permission, $staff_role) {
    $need = isset($nav_permission[$item[0]]) ? $nav_permission[$item[0]] : NULL;
    if ($need === NULL) {
        return TRUE;
    }
    if ($need === 'admin.only') {
        return $staff_role === 'admin';
    }
    return has_permission($need);
}));
?>
<div class="min-h-screen bg-[#0c0e12] text-slate-200 antialiased">
  <aside class="fixed inset-y-0 left-0 z-40 flex w-20 flex-col items-center border-r border-[#282b32] bg-[#111317] py-4">
    <a href="<?= site_url('pos') ?>" class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-[#e5252a] text-sm font-black tracking-tight text-white shadow-glow transition hover:bg-[#d01e23]" title="Nana Crunch POS">
      FB
    </a>
    <div class="my-4 h-px w-10 bg-[#282b32]"></div>
    <nav class="flex w-full flex-1 flex-col items-center gap-1.5 overflow-y-auto">
      <?php foreach ($nav_items as $item): ?>
        <?php $is_active = $current_key === $item[0]; ?>
        <a href="<?= $item[2] ?>" title="<?= html_escape($item[1]) ?>" class="group relative flex h-[58px] w-full flex-col items-center justify-center gap-1 rounded-xl transition <?= $is_active ? 'bg-[#e5252a] text-white shadow-glow' : 'text-slate-500 hover:bg-[#22252b] hover:text-slate-200' ?>">
          <?php if ($is_active): ?><span class="absolute -left-3 h-7 w-1 rounded-r-full bg-[#ffb300]"></span><?php endif; ?>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><?= $item[3] ?></svg>
          <span class="text-[9px] font-bold tracking-wide"><?= html_escape($item[1]) ?></span>
        </a>
      <?php endforeach; ?>
    </nav>
    <a href="<?= site_url('auth/logout') ?>" title="Keluar" class="mt-2 grid h-10 w-10 place-items-center rounded-xl border border-[#282b32] text-slate-500 transition hover:border-[#ef4444]/50 hover:bg-[#ef4444]/10 hover:text-[#ef4444]">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><path d="M10 4H5v16h5"/><path d="M15 8l4 4-4 4M19 12H9"/></svg>
    </a>
  </aside>

  <div class="pl-20">
    <header class="sticky top-0 z-30 grid h-16 grid-cols-[minmax(0,1fr)_minmax(280px,440px)_minmax(0,1fr)] items-center gap-4 border-b border-[#282b32] bg-[#111317]/95 px-5 backdrop-blur">
      <div class="min-w-0">
        <div class="truncate text-sm font-extrabold tracking-tight text-slate-100">Nana Crunch POS</div>
        <div class="truncate text-[11px] text-slate-500">Men's Wear Store Terminal</div>
      </div>
      <form id="global-barcode-form" class="relative" autocomplete="off">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500"><path d="M4 5v14M8 5v14M12 5v14M16 5v14M20 5v14"/></svg>
        <input id="global-barcode" type="search" data-f2-global placeholder="Quick Barcode Scanner..." class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] pl-9 pr-16 text-xs text-slate-100 outline-none transition placeholder:text-slate-600 focus:border-[#e5252a]/70 focus:ring-2 focus:ring-[#e5252a]/10">
        <kbd class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 rounded border border-[#282b32] bg-[#1a1c20] px-1.5 py-0.5 text-[10px] font-bold text-slate-500">[F2]</kbd>
      </form>
      <div class="flex items-center justify-end gap-3">
        <button type="button" class="relative grid h-9 w-9 place-items-center rounded-lg border border-[#282b32] bg-[#1a1c20] text-slate-400 transition hover:bg-[#22252b] hover:text-slate-100" title="Notifikasi">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" class="h-4 w-4"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21h4"/></svg>
          <span class="absolute right-1.5 top-1.5 h-1.5 w-1.5 rounded-full bg-[#e5252a]"></span>
        </button>
        <<?= $staff_role === 'admin' ? 'a href="'.site_url('admin/password').'" title="Ganti password"' : 'div' ?> class="flex items-center gap-2">
          <div class="grid h-9 w-9 place-items-center rounded-lg bg-[#e5252a] text-xs font-black text-white"><?= html_escape($initials) ?></div>
          <div class="hidden leading-tight sm:block">
            <div class="text-xs font-bold text-slate-100"><?= html_escape($staff_name) ?></div>
            <div class="text-[10px] text-slate-500"><?= html_escape($role_text) ?></div>
          </div>
        </<?= $staff_role === 'admin' ? 'a' : 'div' ?>>
      </div>
    </header>

    <main class="mx-auto w-full max-w-[1680px] px-5 py-6">
