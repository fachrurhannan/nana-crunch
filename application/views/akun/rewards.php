<div class="container">
  <div class="row g-4">
    <aside class="col-lg-3"><?php $this->load->view('akun/_nav'); ?></aside>
    <div class="col-lg-9">
      <h3 class="section-title mb-4">Rewards</h3>
      <div class="member-card mb-4">
        <div class="small fw-bold text-uppercase" style="letter-spacing:2px">Nana Crunch Member</div>
        <div class="display-6 brand-font"><?= html_escape($tier->name) ?></div>
        <div class="d-flex justify-content-between align-items-end mt-3">
          <div><div class="small">Pemegang kartu</div><div class="fw-semibold"><?= html_escape($me->name) ?></div></div>
          <div class="text-end"><div class="small">Poin</div><div class="fs-2 fw-bold"><?= (int) $me->points ?></div></div>
        </div>
      </div>
      <div class="panel p-4 mb-3">
        <?php if ($tier->next): ?>
          <div class="d-flex justify-content-between small mb-2"><span><?= html_escape($tier->name) ?></span><span><?= html_escape($tier->next) ?> (<?= (int) $tier->next_at ?> poin)</span></div>
          <div class="tier-bar"><span style="width:<?= (int) $tier->percent ?>%"></span></div>
          <div class="small text-muted mt-2">Kumpulkan <?= (int) $tier->remaining ?> poin lagi untuk naik ke <?= html_escape($tier->next) ?>.</div>
        <?php else: ?>
          <div class="text-center"><i class="bi bi-trophy text-brand fs-2"></i><div class="fw-semibold">Anda berada di tingkat tertinggi!</div></div>
        <?php endif; ?>
      </div>
      <div class="panel p-4">
        <h5 class="brand-font">Cara Kerja</h5>
        <ul class="mb-0">
          <li>Setiap belanja <?= rupiah(site('points_per')) ?> (pesanan berstatus <em>Selesai</em>) = 1 poin.</li>
          <li>Poin dicabut otomatis bila pesanan dibatalkan.</li>
          <?php if ((int) site('first_discount') > 0): ?>
            <li>Diskon <?= (int) site('first_discount') ?>% (maks. <?= rupiah(site('first_discount_max')) ?>) untuk pesanan pertama member.
              <?= $first_order_eligible ? '<strong class="text-brand">Masih tersedia untuk Anda!</strong>' : '<span class="text-muted">(sudah terpakai)</span>' ?></li>
          <?php endif; ?>
          <li>Tingkat: Bronze (0), Silver (100), Gold (300), Platinum (700 poin).</li>
        </ul>
      </div>
    </div>
  </div>
</div>
