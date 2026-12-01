<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= html_escape($title) ?></title>
<style>
  @page { size: <?= (int) $paper ?>mm auto; margin: 0; }
  * { box-sizing: border-box; }
  body {
    margin: 0;
    padding: 8px;
    background: #e9e9e9;
    font-family: "Courier New", Courier, monospace;
    color: #111;
  }
  .receipt {
    width: 58mm;
    margin: 0 auto;
    padding: 6mm 3mm 8mm;
    background: #fff;
    font-size: 10px;
    line-height: 1.35;
  }
  .paper-80 .receipt { width: 80mm; padding: 6mm 4mm 8mm; font-size: 11px; }
  .center { text-align: center; }
  .right { text-align: right; }
  .bold { font-weight: 700; }
  .store {
    font-size: 14px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
  }
  .paper-80 .store { font-size: 16px; }
  .muted { color: #555; }
  .line { border-top: 1px dashed #333; margin: 6px 0; }
  .double { border-top: 3px double #222; margin: 6px 0; }
  table { width: 100%; border-collapse: collapse; }
  td { padding: 2px 0; vertical-align: top; }
  .qty { width: 30px; white-space: nowrap; }
  .amount { width: 62px; text-align: right; white-space: nowrap; }
  .total-row td { padding-top: 4px; font-size: 12px; }
  .paper-80 .total-row td { font-size: 13px; }
  .footer { margin-top: 8px; }
  .no-print {
    max-width: 80mm;
    margin: 0 auto 8px;
    padding: 8px 10px;
    background: #0e1015;
    color: #fcd34d;
    font-family: Arial, sans-serif;
    font-size: 12px;
    border-radius: 8px;
  }
  .no-print button {
    margin-top: 6px;
    padding: 6px 10px;
    border: 0;
    border-radius: 6px;
    background: #fcd34d;
    color: #12100a;
    font-weight: 700;
    cursor: pointer;
  }
  @media print {
    body { background: #fff; padding: 0; }
    .no-print { display: none !important; }
    .receipt { box-shadow: none !important; margin: 0 !important; }
  }
</style>
</head>
<body class="<?= (int) $paper === 80 ? 'paper-80' : '' ?>">
  <div class="no-print">
    Struk <?= (int) $paper ?>mm &mdash; jendela cetak akan terbuka otomatis.
    <br><button type="button" onclick="window.print()">Cetak Ulang</button>
  </div>

  <div class="receipt">
    <div class="center store"><?= html_escape(site('name')) ?></div>
    <div class="center muted"><?= html_escape(site('tagline')) ?></div>
    <div class="center muted"><?= html_escape(site('address')) ?></div>
    <div class="center muted">Telp <?= html_escape(site('phone')) ?></div>

    <div class="line"></div>
    <div class="center bold"><?= html_escape($order->code) ?></div>
    <div class="center muted"><?= date('d/m/Y H:i', strtotime($order->created_at)) ?></div>
    <div class="center muted">Kasir: POS Nana Crunch</div>
    <div class="line"></div>

    <table>
      <tbody>
        <?php foreach ($items as $item): ?>
          <tr>
            <td colspan="3" class="bold"><?= html_escape($item->product_name) ?></td>
          </tr>
          <tr>
            <td class="muted"><?= html_escape($item->size) ?></td>
            <td class="qty"><?= (int) $item->qty ?> x <?= number_format((int) $item->price, 0, ',', '.') ?></td>
            <td class="amount"><?= number_format((int) $item->subtotal, 0, ',', '.') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="line"></div>
    <table>
      <tr><td>Subtotal</td><td class="amount">Rp <?= number_format((int) $order->items_total, 0, ',', '.') ?></td></tr>
      <?php if ((int) $order->base_fee > 0): ?>
        <tr><td>Biaya layanan</td><td class="amount">Rp <?= number_format((int) $order->base_fee, 0, ',', '.') ?></td></tr>
      <?php endif; ?>
      <?php if ((int) $order->delivery_fee > 0): ?>
        <tr><td>Ongkir</td><td class="amount">Rp <?= number_format((int) $order->delivery_fee, 0, ',', '.') ?></td></tr>
      <?php endif; ?>
      <?php if ((int) $order->discount > 0): ?>
        <tr><td>Diskon</td><td class="amount">-Rp <?= number_format((int) $order->discount, 0, ',', '.') ?></td></tr>
      <?php endif; ?>
    </table>
    <div class="double"></div>
    <table>
      <tr class="total-row bold"><td>TOTAL</td><td class="amount">Rp <?= number_format((int) $order->total, 0, ',', '.') ?></td></tr>
    </table>
    <div class="double"></div>

    <table>
      <tr><td class="muted">Pembeli</td><td class="right"><?= html_escape($order->customer_name) ?></td></tr>
      <tr><td class="muted">No. HP</td><td class="right"><?= html_escape($order->phone) ?></td></tr>
      <tr><td class="muted">Jenis</td><td class="right"><?= html_escape(order_type_label($order->order_type)) ?></td></tr>
      <tr><td class="muted">Bayar</td><td class="right"><?= html_escape(payment_label($order->payment_method)) ?></td></tr>
    </table>

    <div class="footer center">
      <div>Terima kasih telah berbelanja.</div>
      <div class="muted">Barang yang sudah dibeli tidak dapat ditukar.</div>
      <div class="muted">Cetak: <?= date('d/m/Y H:i', strtotime($printed_at)) ?></div>
    </div>
  </div>

  <script>
    window.addEventListener('load', function () {
      setTimeout(function () { window.print(); }, 300);
    });
  </script>
</body>
</html>
