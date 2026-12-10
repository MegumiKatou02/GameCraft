<?php
/**
 * MH10 – Quản lý loại vật phẩm
 * @var array $categories
 * @var array|null $editing
 */
$nameErr = error_for('ten_loai');
?>
<h1 class="font-section text-section text-ink-primary">Quản lý loại vật phẩm</h1>

<!-- Thêm / sửa loại -->
<section class="bg-card-bg border border-line-soft rounded-2xl shadow-sm p-5 flex flex-col gap-3">
  <h2 class="font-section text-card-title text-ink-primary"><?= $editing ? 'Sửa loại: ' . e($editing['label']) : 'Thêm loại vật phẩm' ?></h2>

  <form action="<?= $editing ? '/admin/categories/' . (int) $editing['ma_loai'] : '/admin/categories' ?>" method="post" class="flex flex-col sm:flex-row gap-3 items-start sm:items-end">
    <?= csrf_field() ?>
    <div class="flex-1 flex flex-col gap-1.5 w-full">
      <label for="cat-name-input" class="font-section text-label-md text-ink-primary">Tên loại vật phẩm <span class="text-danger-ink">*</span></label>
      <input id="cat-name-input" name="ten_loai" type="text" value="<?= e($editing ? trim($editing['ten_loai']) : old('ten_loai')) ?>" placeholder="Ví dụ: Vũ khí, Trang bị, Nguyên liệu..." class="bg-page-bg border <?= $nameErr ? 'border-danger-action' : 'border-line-soft' ?> text-ink-primary px-4 py-2.5 rounded-xl font-body text-body-md focus:outline-none focus:border-emerald-action focus:ring-2 focus:ring-emerald-tint">
    </div>
    <div class="flex items-center gap-2">
      <?php if ($editing): ?>
        <a href="/admin/categories" class="bg-page-bg border border-line-soft hover:bg-common-tint text-ink-primary px-4 py-2.5 rounded-full font-section text-label-md transition-colors">Hủy</a>
      <?php endif; ?>
      <button type="submit" class="bg-emerald-action hover:bg-emerald-hover text-white px-6 py-2.5 rounded-full font-section text-label-md shrink-0 shadow-sm transition-colors">
        <?= $editing ? 'Lưu' : '+ Thêm loại' ?>
      </button>
    </div>
  </form>

  <?php if ($nameErr): ?>
    <span id="cat-name-error" role="alert" class="inline-block bg-danger-tint text-danger-ink px-3 py-1 rounded-full font-label text-label-sm self-start"><?= e($nameErr) ?></span>
  <?php endif; ?>
  <p class="font-body text-body-md text-ink-secondary">
    Nhập tên hiển thị tiếng Việt. Hệ thống tự chuyển thành slug (<span class="font-mono text-mono">Vũ khí → vukhi</span>)
    để lưu vào cột <span class="font-mono text-mono">ten_loai</span> — khớp với cách dữ liệu hiện có được lưu.
  </p>
</section>

<!-- Bảng -->
<section class="overflow-hidden border border-line-soft rounded-2xl bg-card-bg shadow-sm">
  <div class="overflow-x-auto">
    <table class="w-full border-collapse text-left">
      <thead class="bg-table-alt border-b border-line-soft">
        <tr>
          <th scope="col" class="px-5 py-3.5 w-28 font-section text-label-md text-ink-primary">Mã loại</th>
          <th scope="col" class="px-5 py-3.5 font-section text-label-md text-ink-primary">Tên hiển thị</th>
          <th scope="col" class="px-5 py-3.5 font-section text-label-md text-ink-primary">Slug</th>
          <th scope="col" class="px-5 py-3.5 font-section text-label-md text-ink-primary">Số vật phẩm</th>
          <th scope="col" class="px-5 py-3.5 text-right font-section text-label-md text-ink-primary">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($categories as $cat): ?>
          <tr class="border-b border-line-soft last:border-0 hover:bg-table-alt/70 transition-colors">
            <td class="px-5 py-3.5"><span class="font-mono text-mono tabular-nums text-ink-secondary"><?= (int) $cat['ma_loai'] ?></span></td>
            <td class="px-5 py-3.5"><span class="font-section text-card-title text-ink-primary"><?= e($cat['label']) ?></span></td>
            <td class="px-5 py-3.5"><span class="font-mono text-mono text-ink-secondary"><?= e(trim($cat['ten_loai'])) ?></span></td>
            <td class="px-5 py-3.5"><span class="font-body text-body-md tabular-nums text-ink-secondary"><?= (int) $cat['so_vat_pham'] ?> vật phẩm</span></td>
            <td class="px-5 py-3.5">
              <div class="flex items-center justify-end gap-2">
                <a href="/admin/categories?edit=<?= (int) $cat['ma_loai'] ?>" class="bg-common-tint hover:bg-line-soft text-ink-primary px-3 py-1.5 rounded-lg font-section text-label-sm transition-colors">Sửa</a>
                <?php if ((int) $cat['so_vat_pham'] > 0): ?>
                  <button type="button" disabled title="Không thể xóa vì đang có vật phẩm" class="border border-line-soft bg-common-tint text-ink-secondary px-3 py-1.5 rounded-lg font-section text-label-sm cursor-not-allowed">Xóa</button>
                <?php else: ?>
                  <button type="button" data-dialog-open="delete-cat-<?= (int) $cat['ma_loai'] ?>" class="bg-danger-tint hover:bg-danger-action hover:text-white text-danger-ink px-3 py-1.5 rounded-lg font-section text-label-sm transition-colors">Xóa</button>
                <?php endif; ?>
              </div>

              <div id="delete-cat-<?= (int) $cat['ma_loai'] ?>" role="dialog" aria-modal="true" aria-labelledby="delete-cat-<?= (int) $cat['ma_loai'] ?>-title" hidden
                   class="fixed inset-0 z-50 bg-ink-primary/50 backdrop-blur-sm flex items-center justify-center p-4" data-dialog-overlay>
                <div class="bg-card-bg border border-line-soft rounded-2xl shadow-xl w-full max-w-md p-6 flex flex-col gap-5">
                  <h2 id="delete-cat-<?= (int) $cat['ma_loai'] ?>-title" class="font-section text-card-title text-ink-primary">Xóa loại vật phẩm</h2>
                  <p class="font-body text-body-md text-ink-secondary leading-relaxed">
                    Xóa loại <strong class="text-ink-primary font-semibold"><?= e($cat['label']) ?></strong>? Thao tác này không thể hoàn tác.
                  </p>
                  <div class="flex items-center justify-end gap-3">
                    <button type="button" data-dialog-close class="bg-common-tint hover:bg-line-soft text-ink-primary px-4 py-2 rounded-full font-section text-label-md transition-colors">Hủy</button>
                    <form action="/admin/categories/<?= (int) $cat['ma_loai'] ?>/delete" method="post" class="inline">
                      <?= csrf_field() ?>
                      <button type="submit" class="bg-danger-action hover:bg-danger-ink text-white px-5 py-2 rounded-full font-section text-label-md inline-flex items-center gap-1.5 shadow-sm transition-colors">
                        <span class="material-symbols-outlined text-card-title" aria-hidden="true">delete</span>
                        <span>Xóa</span>
                      </button>
                    </form>
                  </div>
                </div>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
