<?php $items = array('profil' => array('akun', 'bi-person', 'Profil'), 'pesanan' => array('akun/pesanan', 'bi-receipt', 'Pesanan Saya'), 'rewards' => array('rewards', 'bi-gem', 'Rewards'), 'password' => array('akun/password', 'bi-key', 'Ganti Password')); ?>
<div class="panel overflow-hidden mb-3">
  <div class="p-3 border-bottom d-flex align-items-center gap-2" style="border-color:var(--line)!important">
    <span class="avatar-dot" style="width:40px;height:40px;font-size:1.1rem"><?= html_escape(strtoupper(substr($me->name, 0, 1))) ?></span>
    <div class="lh-sm"><div class="fw-semibold"><?= html_escape($me->name) ?></div><div class="small text-muted"><?= (int) $me->points ?> poin</div></div>
  </div>
  <div class="acc-nav">
    <?php foreach ($items as $k => $it): ?>
      <a class="<?= $tab === $k ? 'active' : '' ?>" href="<?= site_url($it[0]) ?>"><i class="bi <?= $it[1] ?>"></i> <?= $it[2] ?></a>
    <?php endforeach; ?>
    <a href="<?= site_url('logout') ?>"><i class="bi bi-box-arrow-right"></i> Keluar</a>
  </div>
</div>
