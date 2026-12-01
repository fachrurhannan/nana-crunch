<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Informasi pesanan
|--------------------------------------------------------------------------
*/
$kode_pesanan = isset($order->code) ? $order->code : '';
$nama_pelanggan = isset($order->customer_name)
    ? $order->customer_name
    : 'Pelanggan';

$metode_pembayaran = isset($payments[$order->payment_method])
    ? $payments[$order->payment_method]
    : (isset($order->payment_method) ? $order->payment_method : '-');

$items_total = isset($order->items_total) ? (float) $order->items_total : 0;
$base_fee = isset($order->base_fee) ? (float) $order->base_fee : 0;
$delivery_fee = isset($order->delivery_fee) ? (float) $order->delivery_fee : 0;
$discount = isset($order->discount) ? (float) $order->discount : 0;
$total = isset($order->total) ? (float) $order->total : 0;

$status_pesanan = isset($order->status) ? $order->status : 'pending';
$jenis_pesanan = isset($order->order_type)
    ? order_type_label($order->order_type)
    : '-';

/*
|--------------------------------------------------------------------------
| Format tanggal transaksi
|--------------------------------------------------------------------------
| Gunakan tanggal dari data jika tersedia.
| Jika tidak tersedia, tampilkan waktu saat halaman dibuka.
|--------------------------------------------------------------------------
*/
$tanggal_transaksi = date('d-m-Y H:i');

if (isset($order->created_at) && !empty($order->created_at)) {
    $timestamp = strtotime($order->created_at);

    if ($timestamp !== false) {
        $tanggal_transaksi = date('d-m-Y H:i', $timestamp);
    }
}

$format_rupiah = function ($angka) {
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
};
?>

<style>
.receipt-paper {
    background: #fff;
    color: #222;
    border-radius: 12px;
    padding: 24px;
}
.receipt-paper table {
    width: 100%;
    border-collapse: collapse;
}
.receipt-paper th,
.receipt-paper td {
    padding: 9px 6px;
    border-bottom: 1px solid #ddd;
    vertical-align: top;
}
.receipt-paper .text-right {
    text-align: right;
}
.receipt-paper .receipt-total td {
    border-top: 2px solid #333;
    border-bottom: 0;
    font-size: 1.1rem;
    font-weight: bold;
}
.print-only {
    display: none;
}
@media print {
    @page {
        size: A4;
        margin: 12mm;
    }

    body * {
        visibility: hidden !important;
    }

    #print-area,
    #print-area * {
        visibility: visible !important;
    }

    #print-area {
        display: block !important;
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        padding: 0 !important;
        margin: 0 !important;
        border: 0 !important;
        box-shadow: none !important;
        background: #fff !important;
        color: #000 !important;
    }

    #print-area .receipt-paper {
        padding: 0 !important;
        border-radius: 0 !important;
    }

    .no-print {
        display: none !important;
    }

    .print-only {
        display: block !important;
    }

    #print-area table {
        width: 100%;
    }

    #print-area th,
    #print-area td {
        border-bottom: 1px solid #ccc;
        padding: 7px 4px;
        color: #000 !important;
    }
}
</style>

<div class="container" style="max-width:760px">
  <div class="panel p-4 p-md-5 no-print">

    <div class="text-center">
      <i class="bi bi-check-circle-fill text-brand" style="font-size:4rem"></i>

      <h3 class="mt-2 gold-grad">Pesanan Berhasil Dibuat!</h3>

      <p class="text-muted">
        Simpan kode pesanan Anda untuk melacak status.
      </p>

      <div class="display-6 brand-font text-brand">
        <?= html_escape($kode_pesanan) ?>
      </div>
    </div>

    <hr>

    <h6 class="brand-font">Order Tracking</h6>

    <?php
    $this->load->view('pesanan/_tracker', array(
        'order' => $order
    ));
    ?>

    <hr>

    <?php
    $this->load->view('pesanan/_summary', array(
        'order' => $order,
        'items' => $items
    ));
    ?>

    <p class="mt-3 mb-2">
      <i class="bi bi-bag-check text-brand"></i>
      <?= html_escape($jenis_pesanan) ?>
    </p>

    <div class="alert alert-warning">
      <strong>
        Pembayaran: <?= html_escape($metode_pembayaran) ?>
      </strong>
      <br>

      <?php if (isset($order->payment_method) && $order->payment_method === 'transfer'): ?>
        Silakan bayar ke
        <strong><?= html_escape(site('bank_info')) ?></strong>,
        lalu konfirmasi pembayaran sesuai instruksi kasir.
      <?php elseif (isset($order->payment_method) && $order->payment_method === 'qris'): ?>
        Silakan lakukan pembayaran melalui QRIS sesuai instruksi pada halaman pembayaran atau kasir.
      <?php else: ?>
        Bayar tunai di kasir
        <?= isset($order->order_type) && $order->order_type === 'delivery'
            ? ' / ke kurir saat pesanan tiba'
            : '' ?>.
      <?php endif; ?>
    </div>

    <?php if (!empty($is_member)): ?>
      <div class="alert alert-info small">
        <i class="bi bi-gem"></i>
        Poin rewards akan masuk otomatis saat pesanan berstatus
        <strong>Selesai</strong>.
      </div>
    <?php endif; ?>

    <?php
      $wa_state = isset($wa_receipt->status) ? $wa_receipt->status : '';
    ?>
    <?php if ($wa_state === 'sent'): ?>
      <div class="alert alert-success small">
        <i class="bi bi-whatsapp"></i>
        Struk pesanan sudah dikirim otomatis ke WhatsApp
        <strong><?= html_escape($order->phone) ?></strong>.
      </div>
    <?php else: ?>
      <div class="alert alert-info small">
        <i class="bi bi-whatsapp"></i>
        Struk pesanan akan dikirim ke WhatsApp
        <strong><?= html_escape($order->phone) ?></strong>.
        Simpan kode pesanan di atas untuk melacak status.
      </div>
    <?php endif; ?>

    <div class="d-flex flex-wrap gap-2 justify-content-center">

      <?php if (!empty($is_member)): ?>
        <a
          class="btn btn-outline-brand"
          href="<?= site_url('akun/pesanan/' . rawurlencode($kode_pesanan)) ?>"
        >
          Lihat di Akun
        </a>
      <?php endif; ?>

      <button type="button" class="btn btn-outline-brand" onclick="cetakDokumen('kwitansi')">
        <i class="bi bi-receipt"></i>
        Cetak Kwitansi
      </button>

      <button type="button" class="btn btn-outline-brand" onclick="cetakDokumen('transaksi')">
        <i class="bi bi-printer"></i>
        Cetak Transaksi
      </button>

      <a class="btn btn-outline-light" href="<?= site_url('produk') ?>">
        Pesan Lagi
      </a>
    </div>
  </div>

  <!-- Dokumen khusus cetak -->
  <div id="print-area" class="receipt-paper print-only">

    <div style="text-align:center; margin-bottom:22px">
      <h2 style="margin-bottom:5px">NANA CRUNCH</h2>
      <p style="margin:0">Bukti Pesanan dan Transaksi</p>
      <p style="margin:5px 0 0">Kode: <strong><?= html_escape($kode_pesanan) ?></strong></p>
    </div>

    <div style="margin-bottom:18px">
      <table>
        <tr>
          <td style="width:35%">Nama pelanggan</td>
          <td>: <?= html_escape($nama_pelanggan) ?></td>
        </tr>
        <tr>
          <td>Nomor telepon</td>
          <td>: <?= html_escape(isset($order->phone) ? $order->phone : '-') ?></td>
        </tr>
        <tr>
          <td>Tanggal transaksi</td>
          <td>: <?= html_escape($tanggal_transaksi) ?></td>
        </tr>
        <tr>
          <td>Jenis pesanan</td>
          <td>: <?= html_escape($jenis_pesanan) ?></td>
        </tr>
        <?php if (!empty($order->address)): ?>
        <tr>
          <td>Alamat pengantaran</td>
          <td>: <?= html_escape($order->address) ?></td>
        </tr>
        <?php endif; ?>
        <tr>
          <td>Metode pembayaran</td>
          <td>: <?= html_escape($metode_pembayaran) ?></td>
        </tr>
        <tr>
          <td>Status pesanan</td>
          <td>: <?= html_escape($status_pesanan) ?></td>
        </tr>
      </table>
    </div>

    <h4 style="margin-bottom:8px">Rincian Produk</h4>

    <table>
      <thead>
        <tr>
          <th style="text-align:left">Produk</th>
          <th class="text-right">Harga</th>
          <th class="text-right">Qty</th>
          <th class="text-right">Subtotal</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $item): ?>
          <tr>
            <td><?= html_escape(item_label($item)) ?></td>
            <td class="text-right"><?= $format_rupiah(isset($item->price) ? $item->price : 0) ?></td>
            <td class="text-right"><?= (int) (isset($item->qty) ? $item->qty : 0) ?></td>
            <td class="text-right"><?= $format_rupiah(isset($item->subtotal) ? $item->subtotal : 0) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <table style="margin-top:14px">
      <tr>
        <td>Subtotal produk</td>
        <td class="text-right"><?= $format_rupiah($items_total) ?></td>
      </tr>
      <tr>
        <td>Biaya layanan</td>
        <td class="text-right"><?= $format_rupiah($base_fee) ?></td>
      </tr>
      <?php if ($delivery_fee > 0): ?>
      <tr>
        <td>Biaya pengantaran</td>
        <td class="text-right"><?= $format_rupiah($delivery_fee) ?></td>
      </tr>
      <?php endif; ?>
      <?php if ($discount > 0): ?>
      <tr>
        <td>Diskon</td>
        <td class="text-right">- <?= $format_rupiah($discount) ?></td>
      </tr>
      <?php endif; ?>
      <tr class="receipt-total">
        <td>TOTAL PEMBAYARAN</td>
        <td class="text-right"><?= $format_rupiah($total) ?></td>
      </tr>
    </table>

    <?php if (!empty($order->notes)): ?>
      <p style="margin-top:14px">
        <strong>Catatan:</strong> <?= html_escape($order->notes) ?>
      </p>
    <?php endif; ?>

    <div style="text-align:center; margin-top:32px">
      <p id="print-caption" style="font-weight:bold">KWITANSI PESANAN</p>
      <p>Terima kasih telah memilih Nana Crunch</p>
      <p style="font-size:12px">Simpan dokumen ini sebagai bukti transaksi.</p>
    </div>

  </div>
</div>

<script>
function cetakDokumen(jenis) {
    var caption = document.getElementById('print-caption');

    if (caption) {
        caption.textContent = jenis === 'kwitansi'
            ? 'KWITANSI PESANAN'
            : 'DETAIL TRANSAKSI';
    }

    window.print();
}
</script>