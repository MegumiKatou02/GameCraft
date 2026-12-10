<?php
/**
 * MH08 – Quản lý công thức
 * @var array $recipes
 * @var int $total
 * @var int $page
 * @var int $pages
 * @var array $filters
 * @var array $categories
 */
$baseQuery = array_filter([
    'q'    => $filters['keyword'],
    'loai' => $filters['category'] ?: '',
]);
?>
<div class="flex items-center justify-between gap-4">
  <h1 class="font-section text-section text-ink-primary">Quản lý công thức</h1>
  <a href="/admin/recipes/create" class="bg-emerald-action hover:bg-emerald-hover text-white px-5 py-2.5 rounded-full font-section text-label-md inline-flex items-center gap-1.5 shadow-sm transition-colors">
    + Thêm công thức
  </a>
</div>

<section class="bg-card-bg border border-line-soft rounded-2xl shadow-sm p-5">
  <form action="/admin/recipes" method="get" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
    <div class="md:col-span-7 flex flex-col gap-1.5">
      <label for="recipe-search" class="font-section text-label-sm text-ink-secondary">Từ khóa</label>
      <input id="recipe-search" type="search" name="q" value="<?= e($filters['keyword']) ?>" placeholder="Nhập tên vật phẩm đầu ra..." class="bg-page-bg border border-line-soft text-ink-primary placeholder:text-ink-secondary px-4 py-2 rounded-xl font-body text-body-md focus:outline-none focus:border-emerald-action focus:ring-2 focus:ring-emerald-tint">
    </div>
    <div class="md:col-span-4 flex flex-col gap-1.5">
      <label for="recipe-filter-cat" class="font-section text-label-sm text-ink-secondary">Loại vật phẩm đầu ra</label>
      <select id="recipe-filter-cat" name="loai" data-select class="bg-page-bg border border-line-soft text-ink-primary px-4 py-2 rounded-xl font-body text-body-md focus:outline-none focus:border-emerald-action focus:ring-2 focus:ring-emerald-tint">
        <option value="">Tất cả loại</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= (int) $cat['ma_loai'] ?>" data-icon="<?= e($cat['icon_url']) ?>" <?= $filters['category'] === $cat['ma_loai'] ? 'selected' : '' ?>><?= e($cat['label']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="md:col-span-1">
      <button type="submit" class="bg-emerald-action hover:bg-emerald-hover text-white w-full px-3 py-2 rounded-xl font-section text-label-md shadow-sm transition-colors" aria-label="Tìm">
        <span class="material-symbols-outlined text-card-title align-middle" aria-hidden="true">search</span>
      </button>
    </div>
  </form>
</section>

<p class="font-body text-body-md text-ink-secondary">
  Tổng <span class="font-body text-ink-primary"><?= (int) $total ?></span> công thức · Trang <?= (int) $page ?> / <?= (int) $pages ?>
</p>

<section class="overflow-hidden border border-line-soft rounded-2xl bg-card-bg shadow-sm">
  <div class="overflow-x-auto">
    <table class="w-full border-collapse text-left">
      <thead class="bg-table-alt border-b border-line-soft">
        <tr>
          <th scope="col" class="px-5 py-3.5 font-section text-label-md text-ink-primary">Vật phẩm đầu ra</th>
          <th scope="col" class="px-5 py-3.5 font-section text-label-md text-ink-primary">Số lượng tạo</th>
          <th scope="col" class="px-5 py-3.5 font-section text-label-md text-ink-primary">Số dòng nguyên liệu</th>
          <th scope="col" class="px-5 py-3.5 font-section text-label-md text-ink-primary">Ngày cập nhật</th>
          <th scope="col" class="px-5 py-3.5 text-right font-section text-label-md text-ink-primary">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($recipes === []): ?>
          <tr><td colspan="5" class="px-5 py-10 text-center font-body text-body-md text-ink-secondary">Không có công thức nào khớp bộ lọc.</td></tr>
        <?php endif; ?>
        <?php foreach ($recipes as $recipe): ?>
          <tr class="border-b border-line-soft last:border-0 hover:bg-table-alt/70 transition-colors">
            <td class="px-5 py-3.5">
              <div class="flex items-center gap-3">
                <img src="<?= e($recipe['image_url']) ?>" alt="<?= e($recipe['ten_vp']) ?>" class="w-10 h-10 object-cover shrink-0">
                <a href="/recipes/<?= (int) $recipe['ma_ct'] ?>" class="font-section text-card-title text-ink-primary hover:text-emerald-action transition-colors"><?= e($recipe['ten_vp']) ?></a>
              </div>
            </td>
            <td class="px-5 py-3.5"><span class="font-mono text-mono tabular-nums text-ink-primary">×<?= (int) $recipe['so_luong_tao'] ?></span></td>
            <td class="px-5 py-3.5"><span class="font-body text-body-md tabular-nums text-ink-secondary"><?= (int) $recipe['so_nguyen_lieu'] ?> nguyên liệu</span></td>
            <td class="px-5 py-3.5"><span class="font-mono text-mono tabular-nums text-ink-secondary"><?= e(vn_date($recipe['ngay_cap_nhat'], false)) ?></span></td>
            <td class="px-5 py-3.5">
              <div class="flex items-center justify-end gap-2">
                <a href="/admin/recipes/<?= (int) $recipe['ma_ct'] ?>/edit" class="bg-common-tint hover:bg-line-soft text-ink-primary px-3 py-1.5 rounded-lg font-section text-label-sm transition-colors">Sửa</a>
                <button type="button" data-dialog-open="delete-recipe-<?= (int) $recipe['ma_ct'] ?>" class="bg-danger-tint hover:bg-danger-action hover:text-white text-danger-ink px-3 py-1.5 rounded-lg font-section text-label-sm transition-colors">Xóa</button>
              </div>

              <div id="delete-recipe-<?= (int) $recipe['ma_ct'] ?>" role="dialog" aria-modal="true" aria-labelledby="delete-recipe-<?= (int) $recipe['ma_ct'] ?>-title" hidden
                   class="fixed inset-0 z-50 bg-ink-primary/50 backdrop-blur-sm flex items-center justify-center p-4" data-dialog-overlay>
                <div class="bg-card-bg border border-line-soft rounded-2xl shadow-xl w-full max-w-md p-6 flex flex-col gap-5">
                  <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3">
                      <div class="w-11 h-11 rounded-xl bg-danger-tint text-danger-ink flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-section" aria-hidden="true">delete_forever</span>
                      </div>
                      <div>
                        <h2 id="delete-recipe-<?= (int) $recipe['ma_ct'] ?>-title" class="font-section text-card-title text-ink-primary">Xác nhận xóa công thức</h2>
                        <p class="font-label text-label-sm text-ink-secondary">Vật phẩm đầu ra vẫn được giữ lại</p>
                      </div>
                    </div>
                    <button type="button" data-dialog-close aria-label="Đóng hộp thoại" class="w-8 h-8 rounded-lg hover:bg-common-tint text-ink-secondary hover:text-ink-primary flex items-center justify-center transition-colors">
                      <span class="material-symbols-outlined text-card-title" aria-hidden="true">close</span>
                    </button>
                  </div>
                  <p class="font-body text-body-md text-ink-secondary leading-relaxed">
                    Xóa công thức chế tạo <strong class="text-ink-primary font-semibold"><?= e($recipe['ten_vp']) ?></strong>? Vật phẩm đầu ra vẫn tồn tại, chỉ mất công thức.
                  </p>
                  <div class="flex items-center justify-end gap-3 pt-1">
                    <button type="button" data-dialog-close class="bg-common-tint hover:bg-line-soft text-ink-primary px-4 py-2 rounded-full font-section text-label-md transition-colors">Hủy</button>
                    <form action="/admin/recipes/<?= (int) $recipe['ma_ct'] ?>/delete" method="post" class="inline">
                      <?= csrf_field() ?>
                      <button type="submit" class="bg-danger-action hover:bg-danger-ink text-white px-5 py-2 rounded-full font-section text-label-md inline-flex items-center gap-1.5 shadow-sm transition-colors">
                        <span class="material-symbols-outlined text-card-title" aria-hidden="true">delete</span>
                        <span>Xóa công thức</span>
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

<?php if ($pages > 1): ?>
  <?php
  // Fixed tính theo viewport: bù bề rộng sidebar, kể cả khi đã thu gọn.
  // Lớp .admin-pager-fixed (public/assets/css/app.css) lo phần bù này.
  $basePath = '/admin/recipes';
  $params = $baseQuery;
  $offsetClass = 'admin-pager-fixed';
  require __DIR__ . '/../../partials/pagination.php';
  ?>
<?php endif; ?>
