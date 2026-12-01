<?php /* butuh: $order, $items */ ?>
<table class="table table-sm align-middle mb-0">
  <tbody>
    <?php foreach ($items as $it): ?>
      <tr><td><?= html_escape(item_label($it)) ?> <span class="text-muted">&times; <?= (int) $it->qty ?></span></td><td class="text-end"><?= rupiah($it->subtotal) ?></td></tr>
    <?php endforeach; ?>
  </tbody>
  <tfoot>
    <tr><td>Biaya layanan</td><td class="text-end"><?= rupiah($order->base_fee) ?></td></tr>
    <?php if ($order->delivery_fee > 0): ?><tr><td>Ongkir</td><td class="text-end"><?= rupiah($order->delivery_fee) ?></td></tr><?php endif; ?>
    <?php if ($order->discount > 0): ?><tr class="text-success"><td>Diskon pesanan pertama</td><td class="text-end">- <?= rupiah($order->discount) ?></td></tr><?php endif; ?>
    <tr><th>Total</th><th class="text-end price"><?= rupiah($order->total) ?></th></tr>
  </tfoot>
</table>
