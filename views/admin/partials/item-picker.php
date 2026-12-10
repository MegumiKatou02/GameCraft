<?php
/**
 * Popup chọn vật phẩm dùng lại cho form công thức (đầu ra + nguyên liệu).
 *
 * @var string $id            id của dialog
 * @var string $title         tiêu đề
 * @var string $target        selector của input/select nhận ma_vp
 * @var array  $items         danh sách vật phẩm (allSimple) — hoặc $pickerItems
 * @var array  $categories    danh sách loại để lọc
 * @var string|null $labelTarget   selector của phần tử hiển thị tên sau khi chọn
 * @var string|null $previewTarget selector img xem trước
 */
$items          = $items ?? $pickerItems ?? [];
$categories     = $categories ?? [];
$labelTarget    = $labelTarget ?? null;
$previewTarget  = $previewTarget ?? null;
$fileTarget     = $fileTarget ?? null;
$fileNameTarget = $fileNameTarget ?? null;
$target         = $target ?? '';
?>
<div id="<?= e($id) ?>" role="dialog" aria-modal="true" aria-labelledby="<?= e($id) ?>-title" hidden
     class="fixed inset-0 z-50 bg-ink-primary/50 backdrop-blur-sm flex items-center justify-center p-4"
     data-dialog-overlay>
  <div class="bg-card-bg border border-line-soft rounded-2xl shadow-xl w-full max-w-2xl max-h-[85vh] flex flex-col overflow-hidden"
       data-item-picker
       data-target="<?= e($target) ?>"
       <?= $labelTarget ? 'data-label-target="' . e($labelTarget) . '"' : '' ?>
       <?= $previewTarget ? 'data-preview-target="' . e($previewTarget) . '"' : '' ?>
       <?= $fileTarget ? 'data-file-target="' . e($fileTarget) . '"' : '' ?>
       <?= $fileNameTarget ? 'data-file-name-target="' . e($fileNameTarget) . '"' : '' ?>>

    <div class="p-5 border-b border-line-soft flex items-center justify-between gap-3">
      <h2 id="<?= e($id) ?>-title" class="font-section text-card-title text-ink-primary"><?= e($title) ?></h2>
      <button type="button" data-dialog-close aria-label="Đóng hộp thoại" class="w-8 h-8 rounded-lg hover:bg-common-tint text-ink-secondary hover:text-ink-primary flex items-center justify-center transition-colors">
        <span class="material-symbols-outlined text-card-title" aria-hidden="true">close</span>
      </button>
    </div>

    <div class="p-5 flex flex-col gap-3 border-b border-line-soft">
      <div class="relative flex items-center">
        <span class="material-symbols-outlined absolute left-3 text-ink-secondary text-card-title" aria-hidden="true">search</span>
        <input type="search" data-picker-search placeholder="Tìm kiếm vật phẩm..." class="w-full bg-page-bg border border-line-soft text-ink-primary placeholder:text-ink-secondary pl-10 pr-3 py-2 rounded-xl font-body text-body-md focus:outline-none focus:border-emerald-action focus:ring-2 focus:ring-emerald-tint">
      </div>
      <select data-select data-picker-category aria-label="Lọc theo loại sản phẩm" class="w-full bg-page-bg border border-line-soft text-ink-primary px-3 py-2 rounded-xl font-body text-body-md focus:outline-none focus:border-emerald-action focus:ring-2 focus:ring-emerald-tint">
        <option value="">Tất cả loại</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= e($cat['label']) ?>" data-icon="<?= e($cat['icon_url']) ?>"><?= e($cat['label']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="p-5 overflow-y-auto thin-scroll">
      <div class="grid grid-cols-4 sm:grid-cols-6 md:grid-cols-8 gap-2">
        <?php foreach ($items as $it): ?>
          <button type="button"
                  data-item="<?= e($it['ten_vp']) ?>"
                  data-id="<?= (int) $it['ma_vp'] ?>"
                  data-cat="<?= e($it['category_label']) ?>"
                  data-file="<?= e($it['hinh_anh']) ?>"
                  title="<?= e($it['ten_vp']) ?>"
                  aria-label="<?= e($it['ten_vp']) ?>"
                  class="aspect-square rounded-xl overflow-hidden border border-line-soft bg-page-bg p-1 hover:border-emerald-action transition-colors">
            <img src="<?= e($it['image_url']) ?>" alt="<?= e($it['ten_vp']) ?>" loading="lazy" class="w-full h-full object-cover rounded-lg">
          </button>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
