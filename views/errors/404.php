<?php
/**
 * Trang 404 — không tìm thấy đường dẫn / vật phẩm / công thức.
 *
 * Được render bằng layouts/error (document HTML đầy đủ), không phụ thuộc
 * database. Có sẵn ô tìm kiếm vật phẩm và các lối đi chính để người dùng
 * không bị "kẹt" ở trang lỗi.
 *
 * @var string $appName
 * @var string|null $hint
 * @var string $currentPath
 */
$hint = $hint ?? 'Đường dẫn bạn truy cập không tồn tại hoặc nội dung đã bị gỡ khỏi hệ thống.';
$path = $currentPath ?? '';
?>
<div class="w-full max-w-lg">
  <div class="bg-card-bg border border-line-soft rounded-3xl shadow-lg p-8 md:p-10 flex flex-col items-center text-center gap-6">

    <a href="/" class="flex items-center gap-2.5" aria-label="<?= e($appName) ?> — Trang chủ">
      <?php $size = 'w-10 h-10'; $class = 'drop-shadow-sm'; require __DIR__ . '/../partials/logo.php'; ?>
      <span class="font-section text-section text-ink-primary"><?= e($appName) ?></span>
    </a>

    <div class="flex flex-col items-center gap-2">
      <p class="font-hero text-[72px] leading-none text-emerald-action [text-shadow:3px_3px_0_#DCFCE7]">404</p>
      <h1 class="font-section text-section text-ink-primary">Không tìm thấy trang</h1>
      <p class="font-body text-body-md text-ink-secondary text-balance"><?= e($hint) ?></p>

      <?php if ($path !== '' && $path !== '/'): ?>
        <p class="max-w-full truncate font-mono text-mono text-ink-secondary bg-common-tint border border-line-soft rounded-full px-3.5 py-1 mt-1" title="<?= e($path) ?>">
          <?= e($path) ?>
        </p>
      <?php endif; ?>
    </div>

    <!-- Tìm nhanh vật phẩm ngay từ trang lỗi -->
    <form action="/items" method="get" role="search"
          class="w-full flex items-center gap-2 bg-page-bg border border-line-soft rounded-full p-1.5 focus-within:border-emerald-action transition-colors">
      <span class="material-symbols-outlined pl-3 text-ink-secondary" aria-hidden="true">search</span>
      <input type="search" name="q" aria-label="Tìm kiếm vật phẩm"
             placeholder="Nhập tên vật phẩm cần tìm..."
             class="flex-1 min-w-0 bg-transparent border-none text-ink-primary placeholder:text-ink-secondary px-2 py-1.5 font-body text-body-md focus:ring-0">
      <button type="submit" class="bg-emerald-action hover:bg-emerald-hover text-white px-5 py-2 rounded-full font-section text-label-md shrink-0 transition-colors">
        Tìm
      </button>
    </form>

    <div class="flex flex-wrap items-center justify-center gap-2.5">
      <a href="/" class="bg-emerald-action hover:bg-emerald-hover text-white px-6 py-2.5 rounded-full font-section text-label-md shadow-sm transition-colors inline-flex items-center gap-2">
        <span class="material-symbols-outlined text-card-title" aria-hidden="true">home</span>
        <span>Về trang chủ</span>
      </a>
      <a href="/items" class="bg-card-bg border border-line-soft hover:border-emerald-action hover:bg-emerald-tint/40 text-ink-primary px-6 py-2.5 rounded-full font-section text-label-md shadow-sm transition-colors">
        Xem vật phẩm
      </a>
      <a href="/recipes" class="bg-card-bg border border-line-soft hover:border-emerald-action hover:bg-emerald-tint/40 text-ink-primary px-6 py-2.5 rounded-full font-section text-label-md shadow-sm transition-colors">
        Công thức chế tạo
      </a>
    </div>
  </div>
</div>
