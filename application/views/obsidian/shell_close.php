    </main>
  </div>
</div>

<div id="obsidian-toast" class="fixed bottom-5 right-5 z-[70] hidden max-w-sm rounded-xl border border-[#282b32] bg-[#1a1c20] px-4 py-3 text-sm text-slate-100 shadow-panel"></div>

<script>
  const obsidianPosUrl = <?= json_encode(site_url('pos')) ?>;
  const obsidianScanner = document.getElementById('global-barcode');
  const obsidianToast = document.getElementById('obsidian-toast');

  function obsidianNotify(message, danger) {
    if (!obsidianToast) return;
    obsidianToast.textContent = message;
    obsidianToast.className = 'fixed bottom-5 right-5 z-[70] max-w-sm rounded-xl border px-4 py-3 text-sm shadow-panel ' + (danger ? 'border-[#ef4444]/40 bg-[#2a1518] text-red-300' : 'border-[#10b981]/40 bg-[#12241d] text-emerald-300');
    obsidianToast.classList.remove('hidden');
    setTimeout(function () { obsidianToast.classList.add('hidden'); }, 3200);
  }

  function focusObsidianScanner() {
    const local = document.querySelector('[data-f2-target]');
    const target = local || obsidianScanner;
    if (target) {
      target.focus();
      if (typeof target.select === 'function') target.select();
    }
  }

  document.addEventListener('keydown', function (event) {
    if (event.key === 'F2') {
      event.preventDefault();
      focusObsidianScanner();
    }
  });

  document.getElementById('global-barcode-form').addEventListener('submit', function (event) {
    event.preventDefault();
    const value = obsidianScanner.value.trim();
    if (value !== '') window.location.assign(obsidianPosUrl + '?q=' + encodeURIComponent(value));
  });
</script>
</body>
</html>
