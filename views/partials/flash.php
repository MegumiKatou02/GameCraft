<?php /** @var array<int, array{type?: string, message: string}> $flashes */ ?>
<?php if (!empty($flashes)): ?>
  <div class="max-w-6xl w-full mx-auto px-4 md:px-8 pt-4 flex flex-col gap-2" role="status" aria-live="polite">
    <?php foreach ($flashes as $flash): ?>
      <?php
      $ok = ($flash['type'] ?? 'success') === 'success';
      $wrap = $ok
          ? 'bg-emerald-tint border-emerald-action/30 text-emerald-ink'
          : 'bg-danger-tint border-danger-action/30 text-danger-ink';
      ?>
      <div class="<?= $wrap ?> border rounded-2xl px-4 py-3 flex items-start gap-3 shadow-sm">
        <span class="material-symbols-outlined text-card-title shrink-0" aria-hidden="true"><?= $ok ? 'check_circle' : 'error' ?></span>
        <p class="font-body text-body-md"><?= e($flash['message']) ?></p>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
