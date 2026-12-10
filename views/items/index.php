<?php
/**
 * MH02B – Danh sách vật phẩm (gộp MH02 kết quả tìm kiếm: cùng một trang, có filter).
 * @var array $items
 * @var int $total
 * @var int $page
 * @var int $pages
 * @var array $filters
 * @var array $categories
 * @var array $rarities
 */
$rarityClasses = \App\Repositories\ItemRepository::RARITY_CLASS;
$baseQuery = array_filter([
    'q'       => $filters['keyword'],
    'loai'    => $filters['category'] ?: '',
    'do_hiem' => $filters['rarity'],
]);
?>
<div class="w-full px-4 md:px-[12.5rem] py-5 flex flex-col gap-5">

  <!-- Thanh lọc -->
  <section class="bg-card-bg border border-line-soft rounded-2xl shadow-sm p-5 flex flex-col gap-4">
    <div class="flex items-center justify-between gap-3 flex-wrap">
      <h1 class="font-section text-section text-ink-primary">Danh sách vật phẩm</h1>
      <span class="bg-emerald-tint text-emerald-ink px-3.5 py-1 rounded-full font-label text-label-sm">Bộ lọc nâng cao</span>
    </div>

    <form action="/items" method="get" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end" role="search">
      <div class="md:col-span-5 flex flex-col gap-1.5">
        <label for="search-keyword" class="font-section text-label-sm text-ink-secondary">Từ khóa</label>
        <input id="search-keyword" type="search" name="q" value="<?= e($filters['keyword']) ?>" placeholder="Nhập tên vật phẩm cần tìm..." class="bg-page-bg border border-line-soft text-ink-primary px-4 py-2.5 rounded-xl font-body text-body-md focus:outline-none focus:border-emerald-action focus:ring-2 focus:ring-emerald-tint">
      </div>

      <div class="md:col-span-3 flex flex-col gap-1.5">
        <label for="filter-category" class="font-section text-label-sm text-ink-secondary">Loại vật phẩm</label>
        <select id="filter-category" name="loai" data-select class="bg-page-bg border border-line-soft text-ink-primary px-4 py-2.5 rounded-xl font-body text-body-md focus:outline-none focus:border-emerald-action focus:ring-2 focus:ring-emerald-tint">
          <option value="">Tất cả loại</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= (int) $cat['ma_loai'] ?>" data-icon="<?= e($cat['icon_url']) ?>" <?= $filters['category'] === $cat['ma_loai'] ? 'selected' : '' ?>>
              <?= e($cat['label']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="md:col-span-2 flex flex-col gap-1.5">
        <label for="filter-rarity" class="font-section text-label-sm text-ink-secondary">Độ hiếm</label>
        <select id="filter-rarity" name="do_hiem" data-select class="bg-page-bg border border-line-soft text-ink-primary px-4 py-2.5 rounded-xl font-body text-body-md focus:outline-none focus:border-emerald-action focus:ring-2 focus:ring-emerald-tint">
          <option value="">Tất cả</option>
          <?php foreach ($rarities as $value => $label): ?>
            <option value="<?= e($value) ?>" data-rarity="<?= e($rarityClasses[$value] ?? 'common') ?>" <?= $filters['rarity'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="md:col-span-2">
        <button type="submit" class="bg-emerald-action hover:bg-emerald-hover text-white w-full px-5 py-2.5 rounded-xl font-section text-label-md inline-flex items-center justify-center gap-2 shadow-sm transition-colors">
          <span class="material-symbols-outlined text-card-title" aria-hidden="true">search</span>
          <span>Tìm kiếm</span>
        </button>
      </div>
    </form>
  </section>

  <!-- Dòng trạng thái -->
  <div class="flex items-center justify-between gap-3 flex-wrap">
    <p class="font-body text-body-md text-ink-secondary">
      Tìm thấy <span class="font-body text-ink-primary"><?= (int) $total ?></span> vật phẩm phù hợp
      <?php if ($baseQuery): ?>
        · <a href="/items" class="text-emerald-action hover:underline">Xóa bộ lọc</a>
      <?php endif; ?>
    </p>
    <span class="font-body text-body-md text-ink-secondary">Trang <?= (int) $page ?> / <?= (int) $pages ?></span>
  </div>

  <?php if ($items === []): ?>
    <div class="bg-card-bg border border-line-soft rounded-2xl p-10 text-center shadow-sm">
      <span class="material-symbols-outlined text-hero text-ink-secondary" aria-hidden="true">search_off</span>
      <p class="font-body text-body-lg text-ink-secondary mt-2">Không tìm thấy vật phẩm phù hợp với bộ lọc.</p>
      <a href="/items" class="inline-block mt-4 font-body text-label-md text-emerald-action hover:text-emerald-hover">Xem toàn bộ vật phẩm</a>
    </div>
  <?php else: ?>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 items-stretch">
      <?php foreach ($items as $item): ?>
        <?php require __DIR__ . '/../partials/item-card.php'; ?>
      <?php endforeach; ?>
    </div>

    <?php if ($pages > 1): ?>
      <?php $basePath = '/items'; $params = $baseQuery; require __DIR__ . '/../partials/pagination.php'; ?>
    <?php endif; ?>
  <?php endif; ?>

</div>
