<?php
/**
 * MH07 / MH07B – Thêm hoặc sửa vật phẩm
 * @var array|null $item
 * @var array $categories
 * @var array $rarities
 */
$isEdit  = $item !== null;
$action  = $isEdit ? '/admin/items/' . (int) $item['ma_vp'] : '/admin/items';
$name    = old('ten_vp', $item['ten_vp'] ?? '');
$desc    = old('mo_ta', $item['mo_ta'] ?? '');
$rarity  = old('do_hiem', $item['do_hiem'] ?? 'THUONG');
$catId   = (int) old('ma_loai', $item['ma_loai'] ?? 0);
$visible = $isEdit ? $item['hien_thi'] : true;
$image   = old('hinh_anh', $item['hinh_anh'] ?? '');
$nameErr = error_for('ten_vp');
?>
<div class="flex items-center gap-3.5">
  <a href="/admin/items" aria-label="Quay lại" class="w-10 h-10 rounded-xl bg-card-bg border border-line-soft hover:bg-common-tint text-ink-primary flex items-center justify-center shadow-sm transition-colors shrink-0">
    <span class="material-symbols-outlined text-card-title" aria-hidden="true">arrow_back</span>
  </a>
  <h1 class="font-section text-section text-ink-primary"><?= $isEdit ? 'Sửa vật phẩm' : 'Thêm vật phẩm' ?></h1>
</div>

<form action="<?= e($action) ?>" method="post" enctype="multipart/form-data" class="flex flex-col gap-4" data-image-upload>
  <?= csrf_field() ?>

  <div class="bg-card-bg border border-line-soft rounded-3xl shadow-sm p-6 grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Cột trái -->
    <div class="lg:col-span-7 flex flex-col gap-4">
      <div class="flex flex-col gap-1.5">
        <label for="item-name" class="font-section text-label-md text-ink-primary">Tên vật phẩm <span class="text-danger-ink">*</span></label>
        <div class="relative">
          <span class="material-symbols-outlined text-card-title <?= $nameErr ? 'text-danger-ink' : 'text-ink-secondary' ?> absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">sell</span>
          <input id="item-name" name="ten_vp" type="text" value="<?= e($name) ?>" placeholder="Nhập tên vật phẩm"
                 <?= $nameErr ? 'aria-invalid="true" aria-describedby="item-name-error"' : '' ?>
                 class="w-full <?= $nameErr ? 'bg-danger-tint/40 border-2 border-danger-action' : 'bg-page-bg border border-line-soft' ?> text-ink-primary placeholder:text-ink-secondary pl-10 pr-4 py-2 rounded-xl font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emerald-tint">
        </div>
        <?php if ($nameErr): ?>
          <span id="item-name-error" role="alert" class="inline-flex items-center gap-1.5 text-danger-ink font-label text-label-sm">
            <span class="material-symbols-outlined text-label-md" aria-hidden="true">info</span>
            <span><?= e($nameErr) ?></span>
          </span>
        <?php endif; ?>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="flex flex-col gap-1.5">
          <label for="item-category" class="font-section text-label-md text-ink-primary">Loại vật phẩm <span class="text-danger-ink">*</span></label>
          <select id="item-category" name="ma_loai" required class="bg-page-bg border border-line-soft text-ink-primary px-4 py-2 rounded-xl font-body text-body-md focus:outline-none focus:border-emerald-action focus:ring-2 focus:ring-emerald-tint">
            <?php foreach ($categories as $cat): ?>
              <option value="<?= (int) $cat['ma_loai'] ?>" <?= $catId === $cat['ma_loai'] ? 'selected' : '' ?>><?= e($cat['label']) ?></option>
            <?php endforeach; ?>
          </select>
          <?php if ($err = error_for('ma_loai')): ?>
            <span class="text-danger-ink font-label text-label-sm"><?= e($err) ?></span>
          <?php endif; ?>
        </div>

        <div class="flex flex-col gap-1.5">
          <label for="item-rarity" class="font-section text-label-md text-ink-primary">Độ hiếm</label>
          <select id="item-rarity" name="do_hiem" class="bg-page-bg border border-line-soft text-ink-primary px-4 py-2 rounded-xl font-body text-body-md focus:outline-none focus:border-emerald-action focus:ring-2 focus:ring-emerald-tint">
            <?php foreach ($rarities as $value => $label): ?>
              <option value="<?= e($value) ?>" <?= $rarity === $value ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="flex flex-col gap-1.5 flex-1">
        <label for="item-desc" class="font-section text-label-md text-ink-primary">Mô tả</label>
        <textarea id="item-desc" name="mo_ta" rows="6" placeholder="Mô tả ngắn về công dụng của vật phẩm" class="flex-1 bg-page-bg border border-line-soft text-ink-primary placeholder:text-ink-secondary px-4 py-2 rounded-xl font-body text-body-md focus:outline-none focus:border-emerald-action focus:ring-2 focus:ring-emerald-tint"><?= e($desc) ?></textarea>
      </div>
    </div>

    <!-- Cột phải: ảnh + trạng thái -->
    <div class="lg:col-span-5 flex flex-col gap-4">
      <div class="flex flex-col gap-1.5 flex-1">
        <span class="font-section text-label-md text-ink-primary">Hình ảnh</span>

        <div class="flex-1 min-h-48 rounded-2xl border-2 border-dashed border-line-soft bg-page-bg p-4 flex flex-col items-center justify-center gap-3 text-center transition-colors"
             data-dropzone>
          <img id="item-image-preview" src="<?= e(item_image($image ?: null)) ?>" alt="Xem trước ảnh vật phẩm" class="w-24 h-24 rounded-xl object-cover">

          <p class="font-body text-body-md text-ink-secondary">
            Kéo thả ảnh <span class="font-mono text-mono">.png</span> (hoặc .jpg/.webp) vào đây để tải lên,<br>
            hoặc chọn sprite có sẵn trong thư viện.
          </p>

          <div class="flex flex-wrap items-center justify-center gap-2">
            <button type="button" data-upload-pick class="bg-emerald-action hover:bg-emerald-hover text-white px-4 py-2 rounded-xl font-section text-label-sm inline-flex items-center gap-2 shadow-sm transition-colors">
              <span class="material-symbols-outlined text-card-title" aria-hidden="true">upload</span>
              <span>Tải ảnh lên</span>
            </button>
            <button type="button" data-dialog-open="item-image-picker" class="bg-card-bg border border-line-soft hover:bg-common-tint text-ink-primary px-4 py-2 rounded-xl font-section text-label-sm inline-flex items-center gap-2 shadow-sm transition-colors">
              <span class="material-symbols-outlined text-card-title" aria-hidden="true">deployed_code</span>
              <span>Chọn sprite</span>
            </button>
          </div>

          <p class="font-label text-label-sm text-ink-secondary" data-upload-error role="alert" hidden></p>
        </div>

        <!-- Input file ẩn: nhận cả kéo thả lẫn bấm nút chọn ảnh. -->
        <input type="file" name="hinh_anh_file" id="item-image-file" accept="image/png,image/jpeg,image/webp"
               class="sr-only" data-upload-input aria-label="Tải ảnh vật phẩm lên">

        <input type="hidden" name="hinh_anh" id="item-image-value" value="<?= e($image) ?>">
        <div class="flex items-center gap-2 font-mono text-mono text-ink-secondary">
          <span>Tệp:</span>
          <span id="item-image-name"><?= e($image ?: '(chưa chọn)') ?></span>
        </div>
        <?php if ($err = error_for('hinh_anh')): ?>
          <span class="text-danger-ink font-label text-label-sm" role="alert"><?= e($err) ?></span>
        <?php endif; ?>
      </div>

      <div class="bg-page-bg border border-line-soft rounded-2xl px-4 py-3 flex items-center justify-between gap-4">
        <div class="flex flex-col gap-0.5">
          <span class="font-section text-label-md text-ink-primary">Hiển thị trên website</span>
          <span class="font-label text-label-sm text-ink-secondary">Tắt để ẩn (hien_thi = 0)</span>
        </div>
        <label class="relative inline-flex items-center cursor-pointer shrink-0">
          <input type="checkbox" name="hien_thi" value="1" <?= $visible ? 'checked' : '' ?> class="sr-only peer" aria-label="Hiển thị trên website">
          <span class="w-12 h-7 bg-line-soft peer-checked:bg-emerald-action rounded-full transition-colors relative after:content-[''] after:absolute after:top-1 after:left-1 after:w-5 after:h-5 after:bg-card-bg after:rounded-full after:shadow-sm after:transition-transform peer-checked:after:translate-x-5"></span>
        </label>
      </div>
    </div>
  </div>

  <div class="flex items-center justify-end gap-3">
    <a href="/admin/items" class="bg-card-bg border border-line-soft hover:bg-common-tint text-ink-primary px-6 py-2.5 rounded-xl font-section text-label-md shadow-sm transition-colors">Hủy</a>
    <button type="submit" class="bg-emerald-action hover:bg-emerald-hover text-white px-6 py-2.5 rounded-xl font-section text-label-md inline-flex items-center gap-2 shadow-sm transition-colors">
      <span class="material-symbols-outlined text-card-title" aria-hidden="true">check</span>
      <span>Lưu vật phẩm</span>
    </button>
  </div>
</form>

<?php
$pickerItems    = (new \App\Repositories\ItemRepository())->allSimple(true, $image);
$id             = 'item-image-picker';
$title          = 'Chọn ảnh vật phẩm';
$target         = '';
$fileTarget     = '#item-image-value';   // ghi tên tệp vào ô hidden hinh_anh
$fileNameTarget = '#item-image-name';
$previewTarget  = '#item-image-preview';
require __DIR__ . '/../partials/item-picker.php';
?>
