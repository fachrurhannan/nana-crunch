<?php if ($order->status === 'batal'): ?>
  <div class="alert alert-danger mb-0"><i class="bi bi-x-circle"></i> Pesanan ini dibatalkan.</div>
<?php else: ?>
  <ul class="tracker">
    <?php foreach (tracker_steps($order->status, $order->order_type) as $st): ?>
      <li class="<?= $st[2] ?>"><span class="dot"><i class="bi <?= $st[1] ?>"></i></span><span><?= html_escape($st[0]) ?></span></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
