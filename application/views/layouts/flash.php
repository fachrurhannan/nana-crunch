<?php foreach (array('success' => 'success', 'error' => 'danger', 'info' => 'info') as $k => $cls): ?>
  <?php if ($msg = $this->session->flashdata($k)): ?>
    <div class="alert alert-<?= $cls ?> alert-dismissible fade show" role="alert">
      <?= html_escape($msg) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>
<?php endforeach; ?>
