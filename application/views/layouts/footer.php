<?php $seg = (string) $this->uri->segment(1); $acct = !empty($auth_user_id) ? 'akun' : (!empty($auth_is_admin) ? 'admin' : 'login'); ?>
</main>
<footer class="nc-foot">
  <strong><?= html_escape(site('name')) ?></strong> &mdash; <?= html_escape(site('tagline')) ?><br>
  <?= html_escape(site('hours')) ?> &bull; <?= html_escape(site('phone')) ?>
</footer>
</div><!-- /.nc-app -->
<a class="wa-float" target="_blank" rel="noopener" href="https://wa.me/<?= html_escape(site('wa')) ?>" aria-label="Chat WhatsApp"><i class="bi bi-whatsapp"></i></a>
<nav class="bottom-nav" aria-label="Navigasi bawah">
  <a href="<?= site_url() ?>" class="<?= $seg == '' ? 'active' : '' ?>"><i class="bi bi-house-door-fill"></i>Beranda</a>
  <a href="<?= site_url('produk') ?>" class="<?= $seg == 'produk' ? 'active' : '' ?>"><i class="bi bi-grid"></i>Menu</a>
  <?php if (!empty($auth_is_staff)): ?>
  <a href="<?= site_url($auth_is_admin ? 'admin/pesanan' : staff_home()) ?>" class="mid"><span class="bub"><i class="bi bi-speedometer2"></i></span><span class="t">Kelola</span></a>
  <?php else: ?>
  <a href="<?= site_url('keranjang') ?>" class="mid"><span class="bub"><i class="bi bi-bag"></i></span><span class="t">Pesanan</span><?php if ($cart_count > 0): ?><span class="badge rounded-pill"><?= (int) $cart_count ?></span><?php endif; ?></a>
  <?php endif; ?>
  <a href="<?= site_url('rewards') ?>" class="<?= $seg == 'rewards' ? 'active' : '' ?>"><i class="bi bi-gift"></i>Promo</a>
  <a href="<?= site_url($acct) ?>" class="<?= in_array($seg, array('akun', 'login', 'daftar'), TRUE) ? 'active' : '' ?>"><i class="bi bi-person"></i>Profil</a>
</nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
