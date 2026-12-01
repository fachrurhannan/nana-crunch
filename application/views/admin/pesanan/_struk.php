<?php
$eligible = in_array($order->status, array('siap_diambil', 'selesai'), TRUE);
$st = $wa_receipt ? $wa_receipt->status : 'none';
$labels = array('none' => array('Belum dikirim', 'text-slate-400 bg-slate-500/10 border-slate-500/30'), 'pending' => array('Menunggu', 'text-amber-300 bg-amber-500/10 border-amber-500/30'), 'sending' => array('Sedang dikirim', 'text-sky-300 bg-sky-500/10 border-sky-500/30'), 'sent' => array('Terkirim', 'text-emerald-300 bg-emerald-500/10 border-emerald-500/30'), 'failed' => array('Gagal', 'text-red-300 bg-red-500/10 border-red-500/30'));
$lab = $labels[$st];
$can_send = $eligible && $st !== 'sent' && $st !== 'sending';
$btn = 'inline-flex h-10 items-center justify-center gap-2 rounded-xl border border-[#282b32] bg-[#1a1c20] px-4 text-xs font-bold text-slate-200 transition hover:border-slate-500';
?>
<section class="rounded-2xl border border-[#282b32] bg-[#111317] p-5 text-xs">
  <div class="mb-3 flex items-center justify-between"><h2 class="text-sm font-extrabold text-white">Struk WhatsApp</h2><span class="rounded-md border px-2 py-0.5 text-[10px] font-extrabold uppercase <?= $lab[1] ?>"><?= $lab[0] ?></span></div>
  <?php if ($wa_receipt && $wa_receipt->status === 'sent'): ?>
    <p class="text-slate-400">Terkirim ke <b class="text-slate-200"><?= html_escape($wa_receipt->phone) ?></b> pada <?= date('d M Y H:i', strtotime($wa_receipt->sent_at)) ?>.<?= $wa_receipt->delivery_status && $wa_receipt->delivery_status !== 'sent' ? ' Status: <b class="text-slate-200">'.html_escape($wa_receipt->delivery_status).'</b>.' : '' ?> Struk hanya dikirim satu kali per transaksi.</p>
  <?php elseif ($wa_receipt && $wa_receipt->status === 'failed'): ?>
    <p class="rounded-lg border border-red-500/30 bg-red-500/10 p-3 text-red-200"><b>Gagal:</b> <?= html_escape($wa_receipt->last_error) ?></p>
  <?php elseif (!$eligible): ?>
    <p class="text-slate-500">Struk otomatis dikirim saat status berubah menjadi Siap Diambil / Selesai.</p>
  <?php else: ?>
    <p class="text-slate-500">Belum ada struk yang dikirim untuk pesanan ini.</p>
  <?php endif; ?>
  <div class="mt-4 flex flex-wrap gap-2">
    <?php if ($can_send): ?>
      <?= form_open('struk/kirim/'.$order->id, array('class' => 'm-0')) ?>
        <button class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 text-xs font-extrabold text-white transition hover:bg-emerald-500" onclick="return confirm('Kirim struk ke WhatsApp <?= html_escape($order->phone) ?>?')"><?= $st === 'failed' ? 'Kirim Ulang Struk' : 'Kirim Struk via WhatsApp' ?></button>
      <?= form_close() ?>
    <?php endif; ?>
    <a class="<?= $btn ?>" href="<?= site_url('struk/pdf/'.$order->id.'?unduh=1') ?>">Unduh PDF</a>
    <a class="<?= $btn ?>" target="_blank" rel="noopener" href="<?= site_url('pos/cetak_struk/'.rawurlencode($order->code).'?paper=80') ?>">Cetak Struk</a>
  </div>
  <?php if (!empty($wa_logs)): ?>
    <div class="mt-4 text-[10px] font-bold uppercase text-slate-500">Riwayat pengiriman</div>
    <ul class="mt-2 space-y-2">
      <?php foreach ($wa_logs as $lg): ?>
        <li class="rounded-lg border border-[#282b32] bg-[#0c0e12] p-3">
          <div class="flex justify-between"><b class="<?= $lg->status === 'sent' ? 'text-emerald-300' : 'text-red-300' ?>"><?= $lg->status === 'sent' ? 'Terkirim' : 'Gagal' ?></b><span class="text-slate-500"><?= date('d/m/Y H:i', strtotime($lg->created_at)) ?></span></div>
          <div class="text-slate-400">Ke: <?= html_escape($lg->phone !== '' ? $lg->phone : '-') ?><?= $lg->delivery_status ? ' &bull; '.html_escape($lg->delivery_status) : '' ?></div>
          <?php if ($lg->error_message): ?><div class="mt-1 text-red-200/90"><?= html_escape($lg->error_message) ?></div><?php endif; ?>
          <?php if ($lg->delivery_error): ?><div class="mt-1 text-amber-200/90">Meta: <?= html_escape($lg->delivery_error) ?></div><?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</section>
