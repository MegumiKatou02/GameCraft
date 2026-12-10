<?php
/**
 * MH03 – Chi tiết vật phẩm
 * @var array $item
 * @var array|null $recipe
 * @var array $related
 */
$r = $item['rarity_class'];
?>
<div class="w-full px-4 md:px-[12.5rem] py-5 flex flex-col gap-5">

  <!-- Breadcrumb -->
  <nav aria-label="Đường dẫn" class="flex items-center gap-2 font-body text-body-md text-ink-secondary">
    <a href="/" class="hover:text-emerald-action transition-colors">Trang chủ</a>
    <span class="material-symbols-outlined text-label-md" aria-hidden="true">chevron_right</span>
    <a href="/items" class="hover:text-emerald-action transition-colors">Vật phẩm</a>
    <span class="material-symbols-outlined text-label-md" aria-hidden="true">chevron_right</span>
    <span class="text-ink-primary font-section"><?= e($item['ten_vp']) ?></span>
  </nav>

  <!-- Panel chi tiết 2 cột -->
  <section class="bg-card-bg border border-line-soft rounded-3xl shadow-sm p-6 grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
    <div class="md:col-span-3 flex justify-center">
      <div class="w-44 h-44 rounded-2xl overflow-hidden shadow-sm">
        <img src="<?= e($item['image_url']) ?>" alt="<?= e($item['ten_vp']) ?>" class="w-full h-full object-cover">
      </div>
    </div>

    <div class="md:col-span-9 flex flex-col gap-5">
      <div class="flex flex-wrap items-center gap-3.5">
        <h1 class="font-hero text-hero-mobile md:text-hero text-ink-primary"><?= e($item['ten_vp']) ?></h1>
        <span class="bg-<?= e($r) ?>-tint text-<?= e($r) ?>-ink px-3.5 py-1 rounded-full font-label text-label-md"><?= e($item['rarity_label']) ?></span>
      </div>

      <dl class="grid grid-cols-2 gap-6 border-y border-line-soft py-4">
        <div class="flex flex-col gap-1">
          <dt class="font-section text-label-sm text-ink-secondary">Loại</dt>
          <dd class="font-body text-card-title text-ink-primary"><?= e($item['category_label']) ?></dd>
        </div>
        <div class="flex flex-col gap-1">
          <dt class="font-section text-label-sm text-ink-secondary">Ngày cập nhật</dt>
          <dd class="font-mono text-mono text-ink-primary tabular-nums"><?= e(vn_date($item['ngay_cap_nhat'])) ?></dd>
        </div>
      </dl>

      <div class="flex flex-col gap-1.5">
        <h2 class="font-section text-label-md text-ink-secondary">Mô tả</h2>
        <p class="font-body text-body-lg text-ink-primary max-w-prose"><?= e($item['mo_ta'] ?: 'Chưa có mô tả cho vật phẩm này.') ?></p>
      </div>

      <?php if ($recipe): ?>
        <div class="pt-1">
          <a href="/recipes/<?= (int) $recipe['ma_ct'] ?>" class="bg-emerald-action hover:bg-emerald-hover text-white px-6 py-3 rounded-full font-section text-label-md inline-flex items-center gap-2.5 shadow-sm transition-colors">
            <span class="material-symbols-outlined text-card-title" aria-hidden="true">menu_book</span>
            <span>Xem công thức chế tạo</span>
          </a>
        </div>
      <?php else: ?>
        <p class="font-body text-body-md text-ink-secondary italic">Vật phẩm này chưa có công thức chế tạo trong hệ thống.</p>
      <?php endif; ?>
    </div>
  </section>

  <!-- Công thức tóm tắt (nếu có) -->
  <?php if ($recipe): ?>
    <section class="bg-card-bg border border-line-soft rounded-2xl shadow-sm p-6 flex flex-col gap-4">
      <h2 class="font-section text-section text-ink-primary">Nguyên liệu cần thiết</h2>
      <div class="overflow-x-auto border border-line-soft rounded-2xl">
        <table class="w-full border-collapse text-left">
          <thead class="bg-table-alt border-b border-line-soft">
            <tr>
              <th scope="col" class="px-5 py-3.5 font-section text-label-md text-ink-primary">Hình ảnh</th>
              <th scope="col" class="px-5 py-3.5 font-section text-label-md text-ink-primary">Tên nguyên liệu</th>
              <th scope="col" class="px-5 py-3.5 text-right font-section text-label-md text-ink-primary">Số lượng</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ((new \App\Repositories\RecipeRepository())->ingredients($recipe['ma_ct']) as $line): ?>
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
    </section>
  <?php endif; ?>

  <!-- Vật phẩm liên quan -->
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
