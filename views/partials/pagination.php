<?php
/**
 * Thanh phân trang, render 2 bản:
 *  1. Bản "inline" nằm ngay dưới danh sách/bảng trong luồng trang — cuộn hết
 *     danh sách là thấy, có khoảng cách an toàn với footer.
 *  2. Bản "fixed" nổi ở đáy màn hình khi cuộn; tự ẩn khi bản inline đã hiện
 *     (JS ở public/assets/js/app.js) để không đè lên footer.
 *
 * @var int $page
 * @var int $pages
 * @var string $basePath  vd: /items
 * @var array $params     tham số lọc hiện tại (không gồm page) để giữ khi đổi trang
 * @var string $offsetClass lớp căn lề thêm — trang admin cần bù bề rộng sidebar
 *                         (dùng .admin-pager-fixed trong app.css).
 */
$params = $params ?? [];
$offsetClass = $offsetClass ?? '';
$link = static function (int $p) use ($basePath, $params): string {
    $params['page'] = $p;
    return $basePath . '?' . http_build_query($params);
};

/**
 * @param string $wrapperClass lớp bao ngoài của <nav>
 * @param string $attrs        thuộc tính nhận diện (data-pagination-inline / -fixed)
 * @param string $label        nhãn cho trình đọc màn hình
 * @param string $jumpId       tiền tố id của ô nhập số trang (mỗi bản một id riêng)
 */
$renderNav = static function (string $wrapperClass, string $attrs, string $label, string $jumpId) use ($link, $page, $pages, $basePath, $params): string {
    // Các tham số lọc hiện tại, gửi kèm khi người dùng tự nhập số trang.
    $jumpHidden = '';
    foreach ($params as $key => $value) {
        if ($key === 'page' || $value === '' || $value === null) {
            continue;
        }
        $jumpHidden .= '<input type="hidden" name="' . e((string) $key) . '" value="' . e((string) $value) . '">';
    }

    $pagesLength = strlen((string) $pages);
    ob_start(); ?>
<nav aria-label="<?= e($label) ?>" <?= $attrs ?> class="<?= $wrapperClass ?>">
  <?php if ($page > 1): ?>
    <a href="<?= e($link($page - 1)) ?>" class="bg-card-bg border border-line-soft hover:bg-common-tint hover:border-emerald-action/50 text-ink-primary px-3 sm:px-3.5 py-1.5 rounded-lg font-section text-label-md inline-flex items-center gap-2 transition-colors">
      <span class="material-symbols-outlined text-card-title" aria-hidden="true">arrow_back</span>
      <span class="hidden sm:inline">Trang trước</span>
    </a>
  <?php else: ?>
    <span class="bg-page-bg border border-line-soft text-ink-secondary px-3 sm:px-3.5 py-1.5 rounded-lg font-section text-label-md inline-flex items-center gap-2 cursor-not-allowed opacity-70">
      <span class="material-symbols-outlined text-card-title" aria-hidden="true">arrow_back</span>
      <span class="hidden sm:inline">Trang trước</span>
    </span>
  <?php endif; ?>

  <div class="hidden sm:flex items-center gap-1.5">
    <?php foreach (pagination_links($page, $pages) as $i => $p): ?>
      <?php if ($p === '…'): ?>
        <?php // Dấu "…" là ô nhập: gõ số trang rồi Enter để nhảy thẳng tới trang đó. ?>
        <form action="<?= e($basePath) ?>" method="get" class="inline-flex items-center justify-center w-8 h-8 text-ink-secondary" title="Nhập số trang để chuyển tới">
          <label class="sr-only" for="<?= e($jumpId) ?>-<?= (int) $i ?>">Số trang muốn chuyển tới</label>
          <input id="<?= e($jumpId) ?>-<?= (int) $i ?>" name="page" type="text" inputmode="numeric" pattern="[0-9]*"
                 maxlength="<?= $pagesLength ?>" placeholder="…" autocomplete="off" aria-label="Nhập số trang" data-page-jump
                 class="pagination-jump w-full bg-transparent border-0 text-center font-section text-mono tabular-nums text-ink-secondary caret-current placeholder:text-ink-secondary focus:outline-none focus:ring-0">
          <?= $jumpHidden ?>
        </form>
      <?php elseif ($p === $page): ?>
        <span aria-current="page" class="bg-emerald-action text-white w-8 h-8 rounded-full inline-flex items-center justify-center font-section text-mono tabular-nums shadow-sm"><?= $p ?></span>
      <?php else: ?>
        <a href="<?= e($link($p)) ?>" class="w-8 h-8 rounded-full inline-flex items-center justify-center font-section text-mono tabular-nums text-ink-secondary hover:text-ink-primary hover:bg-common-tint transition-colors"><?= $p ?></a>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>

  <!-- Màn hình hẹp: không đủ chỗ cho dải số, cho nhập thẳng số trang. -->
  <form action="<?= e($basePath) ?>" method="get" class="sm:hidden inline-flex items-center gap-1.5 font-section text-mono tabular-nums text-ink-secondary">
    <label class="sr-only" for="<?= e($jumpId) ?>-mobile">Số trang muốn chuyển tới</label>
    <span>Trang</span>
    <input id="<?= e($jumpId) ?>-mobile" name="page" type="text" inputmode="numeric" pattern="[0-9]*"
           maxlength="<?= $pagesLength ?>" value="<?= (int) $page ?>" autocomplete="off" aria-label="Nhập số trang" data-page-jump
           class="w-10 bg-page-bg border border-line-soft rounded-lg px-1 py-1 text-center text-ink-primary focus:outline-none focus:border-emerald-action">
    <span>/ <?= (int) $pages ?></span>
    <?= $jumpHidden ?>
  </form>

  <?php if ($page < $pages): ?>
    <a href="<?= e($link($page + 1)) ?>" class="bg-card-bg border border-line-soft hover:bg-common-tint hover:border-emerald-action/50 text-ink-primary px-3 sm:px-3.5 py-1.5 rounded-lg font-section text-label-md inline-flex items-center gap-2 transition-colors">
      <span class="hidden sm:inline">Trang sau</span>
      <span class="material-symbols-outlined text-card-title" aria-hidden="true">arrow_forward</span>
    </a>
  <?php else: ?>
    <span class="bg-page-bg border border-line-soft text-ink-secondary px-3 sm:px-3.5 py-1.5 rounded-lg font-section text-label-md inline-flex items-center gap-2 cursor-not-allowed opacity-70">
      <span class="hidden sm:inline">Trang sau</span>
      <span class="material-symbols-outlined text-card-title" aria-hidden="true">arrow_forward</span>
    </span>
  <?php endif; ?>
</nav>
<?php
    return (string) ob_get_clean();
};
?>
<?= $renderNav(
    'bg-card-bg border border-line-soft rounded-2xl shadow-sm px-3 sm:px-4 py-2.5 mt-5 mb-6 flex items-center justify-between gap-2 sm:gap-4',
    'data-pagination-inline',
    'Phân trang dưới danh sách',
    'page-jump-inline'
) ?>

<?= $renderNav(
    'fixed bottom-3 left-3 right-3 mx-auto max-w-5xl ' . e($offsetClass) . ' z-40 bg-card-bg/95 backdrop-blur-md border border-line-soft rounded-2xl shadow-lg px-3 sm:px-4 py-2.5 flex items-center justify-between gap-2 sm:gap-4 transition-opacity duration-200',
    // Ẩn cho tới khi JS đo xong bề rộng bản inline, tránh thấy thanh nổi
    // hiện ra với bề rộng sai rồi mới co giãn.
    'data-pagination-fixed style="visibility:hidden"',
    'Phân trang',
    'page-jump-fixed'
) ?>

<!-- Chừa chỗ phía dưới để thanh cố định không che dòng cuối của danh sách. -->
<!--<div class="h-24" aria-hidden="true"></div>-->
