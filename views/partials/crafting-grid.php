<?php
/**
 * Lưới chế tạo Minecraft 3x3.
 *
 * @var array $grid  index 1..9 => ['ten_vp','hinh_anh','so_luong','vi_tri'] hoặc null
 */
$slotClass = 'w-12 h-12 md:w-16 md:h-16';
?>
<div class="mc-gui-panel p-3">
  <div class="grid grid-cols-3 grid-rows-3 mc-gui-grid p-0.5" aria-label="Lưới nguyên liệu 3x3">
    <?php for ($i = 1; $i <= 9; $i++): ?>
      <?php $cell = $grid[$i] ?? null; ?>
      <?php if ($cell !== null): ?>
        <div class="<?= $slotClass ?> mc-gui-slot p-1.5 relative" title="<?= e($cell['ten_vp']) ?>">
          <img src="<?= e(item_image($cell['hinh_anh'] ?? null)) ?>" alt="<?= e($cell['ten_vp']) ?>" class="w-full h-full object-cover">
          <?php if ((int) $cell['so_luong'] > 1): ?>
            <span class="mc-gui-count absolute bottom-1 right-1.5 font-mono text-label-sm text-white font-bold"><?= (int) $cell['so_luong'] ?></span>
          <?php endif; ?>
        </div>
      <?php else: ?>
        <div class="<?= $slotClass ?> mc-gui-slot"></div>
      <?php endif; ?>
    <?php endfor; ?>
  </div>
</div>
