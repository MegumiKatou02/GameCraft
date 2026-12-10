<?php
/**
 * MH06 – Quản lý vật phẩm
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
    'q'        => $filters['keyword'],
    'loai'     => $filters['category'] ?: '',
    'do_hiem'  => $filters['rarity'],
    'hien_thi' => $filters['visible'] !== '' ? (string) $filters['visible'] : '',
]);
?>
<div class="flex items-center justify-between gap-4">
  <h1 class="font-section text-section text-ink-primary">Quản lý vật phẩm</h1>
  <a href="/admin/items/create" class="bg-emerald-action hover:bg-emerald-hover text-white px-5 py-2.5 rounded-full font-section text-label-md inline-flex items-center gap-1.5 shadow-sm transition-colors">
    + Thêm vật phẩm
  </a>
</div>

<!-- Bộ lọc -->
<section class="bg-card-bg border border-line-soft rounded-2xl shadow-sm p-5">
  <form action="/admin/items" method="get" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
    <div class="md:col-span-4 flex flex-col gap-1.5">
      <label for="admin-search-item" class="font-section text-label-sm text-ink-secondary">Tìm tên vật phẩm</label>
      <input id="admin-search-item" type="search" name="q" value="<?= e($filters['keyword']) ?>" placeholder="Nhập tên vật phẩm..." class="bg-page-bg border border-line-soft text-ink-primary placeholder:text-ink-secondary px-4 py-2 rounded-xl font-body text-body-md focus:outline-none focus:border-emerald-action focus:ring-2 focus:ring-emerald-tint">
    </div>
    <div class="md:col-span-3 flex flex-col gap-1.5">
      <label for="admin-filter-cat" class="font-section text-label-sm text-ink-secondary">Loại</label>
      <select id="admin-filter-cat" name="loai" data-select class="bg-page-bg border border-line-soft text-ink-primary px-4 py-2 rounded-xl font-body text-body-md focus:outline-none focus:border-emerald-action focus:ring-2 focus:ring-emerald-tint">
        <option value="">Tất cả loại</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= (int) $cat['ma_loai'] ?>" data-icon="<?= e($cat['icon_url']) ?>" <?= $filters['category'] === $cat['ma_loai'] ? 'selected' : '' ?>><?= e($cat['label']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="md:col-span-2 flex flex-col gap-1.5">
      <label for="admin-filter-rarity" class="font-section text-label-sm text-ink-secondary">Độ hiếm</label>
      <select id="admin-filter-rarity" name="do_hiem" data-select class="bg-page-bg border border-line-soft text-ink-primary px-4 py-2 rounded-xl font-body text-body-md focus:outline-none focus:border-emerald-action focus:ring-2 focus:ring-emerald-tint">
        <option value="">Tất cả</option>
        <?php foreach ($rarities as $value => $label): ?>
          <option value="<?= e($value) ?>" data-rarity="<?= e($rarityClasses[$value] ?? 'common') ?>" <?= $filters['rarity'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="md:col-span-2 flex flex-col gap-1.5">
      <label for="admin-filter-status" class="font-section text-label-sm text-ink-secondary">Trạng thái</label>
      <select id="admin-filter-status" name="hien_thi" data-select class="bg-page-bg border border-line-soft text-ink-primary px-4 py-2 rounded-xl font-body text-body-md focus:outline-none focus:border-emerald-action focus:ring-2 focus:ring-emerald-tint">
        <option value="">Tất cả</option>
        <option value="1" <?= $filters['visible'] === 1 ? 'selected' : '' ?>>Đang hiển thị</option>
        <option value="0" <?= $filters['visible'] === 0 ? 'selected' : '' ?>>Đang ẩn</option>
      </select>
    </div>
    <div class="md:col-span-1">
      <button type="submit" class="bg-emerald-action hover:bg-emerald-hover text-white w-full px-3 py-2 rounded-xl font-section text-label-md shadow-sm transition-colors" aria-label="Lọc">
        <span class="material-symbols-outlined text-card-title align-middle" aria-hidden="true">search</span>
      </button>
    </div>
  </form>
</section>

<p class="font-body text-body-md text-ink-secondary">
  Tổng <span class="font-body text-ink-primary"><?= (int) $total ?></span> vật phẩm
  · Trang <?= (int) $page ?> / <?= (int) $pages ?>
</p>

<!-- Bảng -->
<section class="overflow-hidden border border-line-soft rounded-2xl bg-card-bg shadow-sm">
  <div class="overflow-x-auto">
    <table class="w-full border-collapse text-left">
      <thead class="bg-table-alt border-b border-line-soft">
        <tr>
          <th scope="col" class="px-5 py-3.5 font-section text-label-md text-ink-primary">Vật phẩm</th>
          <th scope="col" class="px-5 py-3.5 font-section text-label-md text-ink-primary">Loại</th>
          <th scope="col" class="px-5 py-3.5 font-section text-label-md text-ink-primary">Độ hiếm</th>
          <th scope="col" class="px-5 py-3.5 font-section text-label-md text-ink-primary">Trạng thái</th>
          <th scope="col" class="px-5 py-3.5 font-section text-label-md text-ink-primary">Cập nhật</th>
          <th scope="col" class="px-5 py-3.5 text-right font-section text-label-md text-ink-primary">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($items === []): ?>
          <tr><td colspan="6" class="px-5 py-10 text-center font-body text-body-md text-ink-secondary">Không có vật phẩm nào khớp bộ lọc.</td></tr>
        <?php endif; ?>
        <?php foreach ($items as $item): ?>
          <tr class="border-b border-line-soft last:border-0 hover:bg-table-alt/70 transition-colors">
            <td class="px-5 py-3.5">
              <div class="flex items-center gap-3">
                <img src="<?= e($item['image_url']) ?>" alt="<?= e($item['ten_vp']) ?>" class="w-10 h-10 object-cover shrink-0">
                <div class="flex flex-col">
                  <span class="font-section text-label-md text-ink-primary"><?= e($item['ten_vp']) ?></span>
                  <span class="font-mono text-label-sm text-ink-secondary">#<?= (int) $item['ma_vp'] ?></span>
                </div>
              </div>
            </td>
            <td class="px-5 py-3.5"><span class="font-body text-body-md text-ink-secondary"><?= e($item['category_label']) ?></span></td>
            <td class="px-5 py-3.5">
              <span class="bg-<?= e($item['rarity_class']) ?>-tint text-<?= e($item['rarity_class']) ?>-ink px-2.5 py-1 rounded-full font-label text-label-sm"><?= e($item['rarity_label']) ?></span>
            </td>
            <td class="px-5 py-3.5">
              <?php if ($item['hien_thi']): ?>
                <span class="inline-flex items-center gap-1.5 bg-emerald-tint text-emerald-ink px-2.5 py-1 rounded-full font-label text-label-sm">
                  <span class="w-1.5 h-1.5 rounded-full bg-emerald-action inline-block" aria-hidden="true"></span> Hiển thị
                </span>
              <?php else: ?>
                <span class="inline-flex items-center gap-1.5 bg-common-tint text-common-ink px-2.5 py-1 rounded-full font-label text-label-sm">
                  <span class="w-1.5 h-1.5 rounded-full bg-common-ink inline-block" aria-hidden="true"></span> Đang ẩn
                </span>
              <?php endif; ?>
            </td>
            <td class="px-5 py-3.5"><span class="font-mono text-mono text-ink-secondary tabular-nums"><?= e(vn_date($item['ngay_cap_nhat'], false)) ?></span></td>
            <td class="px-5 py-3.5">
              <div class="flex items-center justify-end gap-2">
                <a href="/items/<?= (int) $item['ma_vp'] ?>" class="bg-page-bg border border-line-soft hover:bg-common-tint text-ink-primary px-3 py-1.5 rounded-lg font-section text-label-sm transition-colors">Xem</a>
                <a href="/admin/items/<?= (int) $item['ma_vp'] ?>/edit" class="bg-common-tint hover:bg-line-soft text-ink-primary px-3 py-1.5 rounded-lg font-section text-label-sm transition-colors">Sửa</a>

                <form action="/admin/items/<?= (int) $item['ma_vp'] ?>/visibility" method="post" class="inline">
                  <?= csrf_field() ?>
                  <button type="submit" class="bg-page-bg border border-line-soft hover:bg-common-tint text-ink-primary px-3 py-1.5 rounded-lg font-section text-label-sm transition-colors">
                    <?= $item['hien_thi'] ? 'Ẩn' : 'Hiện' ?>
                  </button>
                </form>

                <button type="button" data-dialog-open="delete-item-<?= (int) $item['ma_vp'] ?>" class="bg-danger-tint hover:bg-danger-action hover:text-white text-danger-ink px-3 py-1.5 rounded-lg font-section text-label-sm transition-colors">Xóa</button>
              </div>

              <!-- Popup xác nhận xóa (MH06C) -->
              <div id="delete-item-<?= (int) $item['ma_vp'] ?>" role="dialog" aria-modal="true" aria-labelledby="delete-item-<?= (int) $item['ma_vp'] ?>-title" hidden
                   class="fixed inset-0 z-50 bg-ink-primary/50 backdrop-blur-sm flex items-center justify-center p-4" data-dialog-overlay>
                <div class="bg-card-bg border border-line-soft rounded-2xl shadow-xl w-full max-w-md p-6 flex flex-col gap-5">
                  <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3">
                      <div class="w-11 h-11 rounded-xl bg-danger-tint text-danger-ink flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-section" aria-hidden="true">delete_forever</span>
                      </div>
                      <div>
                        <h2 id="delete-item-<?= (int) $item['ma_vp'] ?>-title" class="font-section text-card-title text-ink-primary">Xác nhận xóa vật phẩm</h2>
                        <p class="font-label text-label-sm text-ink-secondary">Thao tác xóa vĩnh viễn</p>
                      </div>
                    </div>
                    <button type="button" data-dialog-close aria-label="Đóng hộp thoại" class="w-8 h-8 rounded-lg hover:bg-common-tint text-ink-secondary hover:text-ink-primary flex items-center justify-center transition-colors">
                      <span class="material-symbols-outlined text-card-title" aria-hidden="true">close</span>
                    </button>
                  </div>

                  <p class="font-body text-body-md text-ink-secondary leading-relaxed">
                    Bạn có chắc chắn muốn xóa vật phẩm <strong class="text-ink-primary font-semibold"><?= e($item['ten_vp']) ?></strong> khỏi danh sách? Hành động này không thể hoàn tác.
                    Nếu vật phẩm đang được dùng trong công thức, hệ thống sẽ từ chối và gợi ý ẩn thay vì xóa.
                  </p>

                  <div class="flex items-center justify-end gap-3 pt-1">
                    <button type="button" data-dialog-close class="bg-common-tint hover:bg-line-soft text-ink-primary px-4 py-2 rounded-full font-section text-label-md transition-colors">Hủy</button>
                    <form action="/admin/items/<?= (int) $item['ma_vp'] ?>/delete" method="post" class="inline">
                      <?= csrf_field() ?>
                      <button type="submit" class="bg-danger-action hover:bg-danger-ink text-white px-5 py-2 rounded-full font-section text-label-md inline-flex items-center gap-1.5 shadow-sm transition-colors">
                        <span class="material-symbols-outlined text-card-title" aria-hidden="true">delete</span>
                        <span>Xóa vật phẩm</span>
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
  $basePath = '/admin/items';
  $params = $baseQuery;
  $offsetClass = 'admin-pager-fixed';
  require __DIR__ . '/../../partials/pagination.php';
  ?>
<?php endif; ?>
