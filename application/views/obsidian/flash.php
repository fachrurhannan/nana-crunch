<?php foreach (array('success' => 'emerald', 'error' => 'red', 'info' => 'sky') as $k => $c): ?>
  <?php if ($msg = $this->session->flashdata($k)): ?>
    <div class="mb-4 rounded-xl border px-4 py-3 text-xs font-semibold <?= $c === 'emerald' ? 'border-emerald-500/30 bg-emerald-500/10 text-emerald-300' : ($c === 'red' ? 'border-[#e5252a]/40 bg-[#e5252a]/10 text-[#ff8a8e]' : 'border-sky-500/30 bg-sky-500/10 text-sky-300') ?>"><?= html_escape($msg) ?></div>
  <?php endif; ?>
<?php endforeach; ?>
