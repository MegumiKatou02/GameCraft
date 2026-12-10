<?php
/**
 * MH04 – Công thức chế tạo
 * @var array $recipe
 * @var array|null $item
 * @var array $ingredients
 * @var array $grid
 * @var array $related
 */
$rarityClass = \App\Repositories\ItemRepository::RARITY_CLASS[$recipe['do_hiem']] ?? 'common';
$rarityLabel = \App\Repositories\ItemRepository::RARITIES[$recipe['do_hiem']] ?? $recipe['do_hiem'];
?>
<div class="w-full px-4 md:px-[12.5rem] py-5 flex flex-col gap-5">

  <nav aria-label="Đường dẫn" class="flex items-center gap-2 font-body text-body-md text-ink-secondary">
    <a href="/" class="hover:text-emerald-action transition-colors">Trang chủ</a>
    <span class="material-symbols-outlined text-label-md" aria-hidden="true">chevron_right</span>
    <a href="/recipes" class="hover:text-emerald-action transition-colors">Công thức chế tạo</a>
    <span class="material-symbols-outlined text-label-md" aria-hidden="true">chevron_right</span>
    <span class="text-ink-primary font-section"><?= e($recipe['ten_vp']) ?></span>
  </nav>

  <!-- Panel đầu ra -->
  <section class="bg-card-bg border border-line-soft rounded-3xl shadow-sm p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
    <div class="flex items-center gap-4">
      <div class="w-20 h-20 overflow-hidden shrink-0">
        <img src="<?= e($recipe['image_url']) ?>" alt="<?= e($recipe['ten_vp']) ?>" class="w-full h-full object-cover">
      </div>
      <div class="flex flex-col gap-1">
        <h1 class="font-section text-section text-ink-primary"><?= e($recipe['ten_vp']) ?></h1>
        <span class="bg-<?= e($rarityClass) ?>-tint text-<?= e($rarityClass) ?>-ink px-3 py-0.5 rounded-full font-label text-label-sm self-start">Độ hiếm: <?= e($rarityLabel) ?></span>
      </div>
    </div>

    <div class="flex items-center gap-4">
      <div class="bg-page-bg border border-line-soft rounded-2xl px-5 py-3 flex flex-col gap-0.5">
        <span class="font-section text-label-sm text-ink-secondary">Số lượng tạo ra</span>
        <span class="font-body text-card-title text-ink-primary tabular-nums"><?= (int) $recipe['so_luong_tao'] ?> vật phẩm</span>
      </div>
      <?php if ($item): ?>
        <a href="/items/<?= (int) $item['ma_vp'] ?>" class="bg-card-bg border border-line-soft hover:bg-common-tint text-ink-primary px-5 py-2.5 rounded-full font-section text-label-md shadow-sm transition-colors">
          Chi tiết vật phẩm
        </a>
      <?php endif; ?>
    </div>
  </section>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <div class="lg:col-span-8 flex flex-col gap-6">
      <!-- Nguyên liệu -->
      <section class="bg-card-bg border border-line-soft rounded-2xl shadow-sm p-6 flex flex-col gap-4">
        <h2 class="font-section text-card-title text-ink-primary">Nguyên liệu cần thiết</h2>

        <div class="w-full overflow-x-auto border border-line-soft rounded-2xl bg-card-bg">
          <table class="w-full border-collapse text-left">
            <thead class="bg-table-alt border-b border-line-soft">
              <tr>
                <th scope="col" class="px-5 py-3.5 font-section text-label-md text-ink-primary">Hình ảnh</th>
                <th scope="col" class="px-5 py-3.5 font-section text-label-md text-ink-primary">Tên nguyên liệu</th>
                <th scope="col" class="px-5 py-3.5 text-right font-section text-label-md text-ink-primary">Số lượng</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($ingredients as $line): ?>
                <tr class="border-b border-line-soft last:border-0 hover:bg-table-alt/70 transition-colors">
                  <td class="px-5 py-3.5">
                    <img src="<?= e(item_image($line['hinh_anh'] ?? null)) ?>" alt="<?= e($line['ten_vp']) ?>" class="w-10 h-10 rounded-lg object-cover">
                  </td>
                  <td class="px-5 py-3.5">
                    <a href="/items/<?= (int) $line['ma_vp'] ?>" class="font-section text-label-md text-emerald-action hover:underline"><?= e($line['ten_vp']) ?></a>
                  </td>

                  <td class="px-5 py-3.5 text-right">
                    <span class="font-mono text-mono tabular-nums text-ink-primary bg-common-tint px-2.5 py-1 rounded-full">×<?= (int) $line['tong_so_luong'] ?></span>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <?php if (!empty($recipe['ghi_chu'])): ?>
          <div class="bg-page-bg border border-line-soft rounded-2xl p-4">
            <h3 class="font-section text-label-md text-ink-secondary mb-1">Hướng dẫn chế tạo</h3>
            <p class="font-body text-body-md text-ink-primary"><?= nl2br(e($recipe['ghi_chu'])) ?></p>
          </div>
        <?php endif; ?>
      </section>

      <p class="font-mono text-mono text-ink-secondary">Cập nhật lúc <?= e(vn_date($recipe['ngay_cap_nhat'])) ?></p>
    </div>

    <!-- Lưới 3x3 -->
    <aside class="lg:col-span-4 bg-card-bg border border-line-soft rounded-2xl shadow-sm p-6 flex flex-col gap-4">
      <div class="flex items-center justify-between">
        <h2 class="font-section text-card-title text-ink-primary">Bàn chế tạo</h2>
        <span class="bg-emerald-tint text-emerald-ink px-3 py-0.5 rounded-full font-label text-label-sm">3×3</span>
      </div>
      <div class="flex items-center justify-center">
        <?php require __DIR__ . '/../partials/crafting-grid.php'; ?>
      </div>
    </aside>
  </div>

  <?php if ($related !== []): ?>
    <section class="flex flex-col gap-5">
      <h2 class="font-section text-section text-ink-primary">Vật phẩm liên quan</h2>
      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 items-stretch">
        <?php foreach ($related as $item): ?>
          <?php require __DIR__ . '/../partials/item-card.php'; ?>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>

</div>
