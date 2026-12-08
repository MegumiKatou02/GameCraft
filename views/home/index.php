<?php
/**
 * MH01 – Trang chủ
 * @var array $featured
 * @var array $categories
 * @var int $activeCategory
 * @var string $keyword
 * @var int $totalVisible
 */
?>
<div class="max-w-6xl w-full mx-auto px-4 md:px-8 py-5 flex flex-col gap-5">

  <!-- Hero banner -->
  <section class="relative w-full overflow-hidden border border-line-soft rounded-3xl shadow-md">
    <img src="/assets/img/bg/background.png" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover">
    <div class="relative z-10 bg-gradient-to-r from-ink-primary/80 via-ink-primary/55 to-ink-primary/25 px-6 md:px-10 py-8 flex flex-col gap-4">
      <div class="flex flex-col gap-2 max-w-3xl">
        <span class="inline-flex items-center gap-2 bg-white/95 text-emerald-ink px-3.5 py-1 rounded-full font-label text-label-sm self-start shadow-sm">
          <span class="w-2 h-2 rounded-full bg-emerald-action inline-block" aria-hidden="true"></span>
          Tra cứu vật phẩm &amp; công thức
        </span>

        <h1 class="font-hero text-hero-mobile md:text-hero text-white text-balance
                   [text-shadow:1px_1px_0_rgba(0,0,0,0.45),2px_2px_0_rgba(0,0,0,0.4),3px_3px_0_rgba(0,0,0,0.35),4px_4px_0_rgba(0,0,0,0.3),6px_6px_12px_rgba(0,0,0,0.5)]">
          Tra cứu vật phẩm &amp; công thức chế tạo
        </h1>

        <p class="font-body text-body-lg text-white/95 drop-shadow-sm">
          Nhập tên vật phẩm để bắt đầu tra cứu nhanh chóng.
        </p>
      </div>

      <div class="w-full max-w-2xl">
        <form action="/items" method="get" class="flex items-center gap-2 bg-white border-2 border-white/80 rounded-full p-1.5 shadow-lg focus-within:border-emerald-action" role="search">
          <span class="material-symbols-outlined pl-3 text-ink-secondary" aria-hidden="true">search</span>
          <input type="search" name="q" value="<?= e($keyword) ?>" aria-label="Tìm kiếm vật phẩm" placeholder="Nhập tên vật phẩm cần tìm..." class="flex-1 min-w-0 bg-transparent border-none text-ink-primary placeholder:text-ink-secondary px-2 py-2 font-body text-body-md focus:ring-0">
          <button type="submit" class="bg-emerald-action hover:bg-emerald-hover text-white px-6 py-2 rounded-full font-label text-label-md inline-flex items-center gap-2 shrink-0 transition-colors">
            <span>Tìm kiếm</span>
          </button>
        </form>
      </div>
    </div>
  </section>

  <!-- Loại vật phẩm -->
  <section class="flex flex-col gap-3.5">
    <div class="flex items-center justify-between">
      <h2 class="font-section text-section text-ink-primary">Loại vật phẩm</h2>
      <a href="/items" class="font-label text-label-md text-emerald-action hover:text-emerald-hover transition-colors">Xem tất cả</a>
    </div>

    <div class="flex flex-wrap items-center gap-3" role="group" aria-label="Lọc theo loại vật phẩm">
      <a href="/" class="<?= $activeCategory === 0 ? 'bg-emerald-action hover:bg-emerald-hover text-white shadow-sm' : 'bg-card-bg border border-line-soft hover:border-emerald-action hover:bg-emerald-tint/40 text-ink-primary shadow-sm' ?> px-5 py-2 rounded-full font-label text-label-md transition-colors" aria-pressed="<?= $activeCategory === 0 ? 'true' : 'false' ?>">
        Tất cả
      </a>
      <?php foreach ($categories as $cat): ?>
        <?php $isActive = $activeCategory === $cat['ma_loai']; ?>
        <a href="/?loai=<?= (int) $cat['ma_loai'] ?>" class="<?= $isActive ? 'bg-emerald-action hover:bg-emerald-hover text-white shadow-sm' : 'bg-card-bg border border-line-soft hover:border-emerald-action hover:bg-emerald-tint/40 text-ink-primary shadow-sm' ?> <?= $cat['icon_url'] !== '' ? 'pl-3 pr-5 py-1.5' : 'px-5 py-2' ?> rounded-full font-label text-label-md <?= $cat['icon_url'] !== '' ? 'inline-flex items-center gap-2.5' : '' ?> transition-colors" aria-pressed="<?= $isActive ? 'true' : 'false' ?>">
          <?php if ($cat['icon_url'] !== ''): ?>
            <img src="<?= e($cat['icon_url']) ?>" alt="" aria-hidden="true" class="w-6 h-6 object-cover shrink-0">
          <?php endif; ?>
          <span><?= e($cat['label']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Vật phẩm nổi bật -->
  <section class="flex flex-col gap-3.5">
    <div class="flex items-center justify-between gap-3 flex-wrap">
      <h2 class="font-section text-section text-ink-primary">
        <?= ($keyword !== '') ? 'Kết quả tra cứu' : 'Mới cập nhật / vật phẩm nổi bật' ?>
      </h2>
      <span class="bg-card-bg border border-line-soft px-3.5 py-1 rounded-full font-body text-body-md text-ink-secondary shadow-sm">
        <?= count($featured) ?> vật phẩm đang hiển thị
      </span>
    </div>

    <?php if ($featured === []): ?>
      <div class="bg-card-bg border border-line-soft rounded-2xl p-10 text-center shadow-sm">
        <span class="material-symbols-outlined text-hero text-ink-secondary" aria-hidden="true">search_off</span>
        <p class="font-body text-body-lg text-ink-secondary mt-2">Không tìm thấy vật phẩm phù hợp.</p>
        <a href="/items" class="inline-block mt-4 font-label text-label-md text-emerald-action hover:text-emerald-hover">Xem toàn bộ vật phẩm</a>
      </div>
    <?php else: ?>
      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 items-stretch">
        <?php foreach ($featured as $item): ?>
          <?php require __DIR__ . '/../partials/item-card.php'; ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

</div>
