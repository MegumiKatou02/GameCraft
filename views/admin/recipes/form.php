<?php
/**
 * MH09 / MH09C – Thêm / sửa công thức.
 *
 * Nguyên liệu được nhập trực tiếp trên bàn chế tạo 3x3:
 *  - Nhấn một ô  → mở popup chọn vật phẩm (tìm kiếm + lọc theo loại).
 *  - Chuột phải  → xoá vật phẩm ở riêng ô đó.
 *
 * Khi SỬA công thức, vật phẩm đầu ra bị khoá theo công thức đang mở: chỉ
 * sửa được nguyên liệu, số lượng tạo ra và hướng dẫn. Muốn đổi đầu ra thì
 * xoá công thức cũ và tạo công thức mới (mỗi vật phẩm chỉ có một công thức).
 *
 * @var array|null $recipe
 * @var array $itemOptions    mọi vật phẩm — dùng cho nguyên liệu và popup chọn
 * @var array $outputOptions  vật phẩm chưa có công thức — chỉ dùng khi thêm mới
 * @var array|null $outputItem  vật phẩm đầu ra đang hiển thị (khi sửa: của công thức)
 * @var array $categories     danh sách loại vật phẩm — lọc trong popup chọn ô
 * @var array $slotState  index 1..9 => ['ma_vp'=>int,'so_luong'=>int] | null
 * @var array $summary    [['ma_vp','ten_vp','image_url','so_luong','vi_tri'=>[int]], ...]
 */
$isEdit    = $recipe !== null;
$action    = $isEdit ? '/admin/recipes/' . (int) $recipe['ma_ct'] : '/admin/recipes';
$qty       = old('so_luong_tao', (string) ($recipe['so_luong_tao'] ?? 1));
$guide     = old('ghi_chu', $recipe['ghi_chu'] ?? '');

$itemsById = [];
foreach ($itemOptions as $opt) {
    $itemsById[(int) $opt['ma_vp']] = $opt;
}

// Thêm mới: chọn đầu ra từ những vật phẩm chưa có công thức.
// Sửa: đầu ra cố định theo công thức đang mở — bỏ qua cả danh sách lẫn $_POST.
$outputId = $isEdit
    ? (int) $recipe['ma_vp']
    : (int) old('ma_vp', $outputOptions[0]['ma_vp'] ?? 0);

if ($isEdit) {
    $outputItem = $itemsById[$outputId] ?? ($recipe ?: null);
} else {
    $outputItem = null;

    foreach ($outputOptions as $opt) {
        if ($opt['ma_vp'] === $outputId) {
            $outputItem = $opt;
            break;
        }
    }
}

// Sửa công thức luôn có đầu ra hợp lệ; thêm mới chỉ có khi còn vật phẩm trống.
$canPickOutput = $isEdit || $outputOptions !== [];
$fallbackImage = '/assets/img/items/crafting_table.png';
?>
<div class="flex items-center gap-3.5">
  <a href="/admin/recipes" aria-label="Quay lại" class="w-10 h-10 rounded-xl bg-card-bg border border-line-soft hover:bg-common-tint text-ink-primary flex items-center justify-center shadow-sm transition-colors shrink-0">
    <span class="material-symbols-outlined text-card-title" aria-hidden="true">arrow_back</span>
  </a>
  <h1 class="font-section text-section text-ink-primary"><?= $isEdit ? 'Sửa công thức: ' . e($recipe['ten_vp']) : 'Thêm công thức' ?></h1>
</div>

<form action="<?= e($action) ?>" method="post" class="flex flex-col gap-4" data-recipe-form>
  <?= csrf_field() ?>

  <div class="bg-card-bg border border-line-soft rounded-3xl shadow-sm p-6 flex flex-col gap-6">
    <!-- Đầu ra + số lượng + hướng dẫn -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      <div class="lg:col-span-5 flex flex-col gap-4">
        <div class="flex flex-col gap-1.5">
          <label<?= $isEdit ? '' : ' for="recipe-output"' ?> class="font-section text-label-md text-ink-primary">Vật phẩm đầu ra <span class="text-danger-ink">*</span></label>
          <?php if (!$canPickOutput): ?>
            <?php // Mọi vật phẩm đều đã có công thức: không còn gì để tạo mới. ?>
            <div class="flex items-start gap-2.5 bg-emerald-tint border border-line-soft rounded-xl px-4 py-3 text-emerald-ink">
              <span class="material-symbols-outlined text-card-title shrink-0" aria-hidden="true">info</span>
              <p class="font-body text-body-md">
                Mọi vật phẩm đều đã có công thức chế tạo.
                <a href="/admin/recipes" class="font-label text-label-md underline hover:text-emerald-hover">Mở danh sách công thức</a> để sửa công thức hiện có.
              </p>
            </div>
          <?php elseif ($isEdit): ?>
          <?php // Sửa công thức: đầu ra cố định, chỉ xem — đổi đầu ra thì tạo công thức mới. ?>
          <div class="flex items-center gap-2 min-w-0 bg-common-tint border border-line-soft rounded-xl px-4 py-2.5">
            <div class="w-10 h-10 rounded-lg overflow-hidden shrink-0">
              <img src="<?= e($outputItem['image_url'] ?? $fallbackImage) ?>" alt="<?= e($recipe['ten_vp']) ?>" class="w-full h-full object-cover">
            </div>
            <span class="flex-1 min-w-0 font-body text-body-md text-ink-primary truncate"><?= e($recipe['ten_vp']) ?> — <?= e($outputItem['category_label'] ?? $recipe['category_label'] ?? '') ?></span>
          </div>
          <span class="font-body text-label-sm text-ink-secondary">Không thể đổi vật phẩm đầu ra khi sửa. Muốn đổi, hãy xoá công thức này và tạo công thức mới.</span>
          <?php else: ?>
          <div class="flex items-center gap-2 min-w-0">
            <div class="w-10 h-10 rounded-lg overflow-hidden shrink-0">
              <img id="recipe-output-preview" src="<?= e($outputItem['image_url'] ?? $fallbackImage) ?>" alt="Vật phẩm đầu ra" class="w-full h-full object-cover">
            </div>
            <select id="recipe-output" name="ma_vp" required class="flex-1 min-w-0 bg-page-bg border border-line-soft text-ink-primary px-4 py-2.5 rounded-xl font-body text-body-md focus:outline-none focus:border-emerald-action focus:ring-2 focus:ring-emerald-tint">
              <?php foreach ($outputOptions as $opt): ?>
                <option value="<?= (int) $opt['ma_vp'] ?>" data-image="<?= e($opt['image_url']) ?>" <?= $outputId === $opt['ma_vp'] ? 'selected' : '' ?>>
                  <?= e($opt['ten_vp']) ?> — <?= e($opt['category_label']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <span class="font-body text-label-sm text-ink-secondary">Chỉ hiện vật phẩm chưa có công thức chế tạo.</span>
          <?php endif; ?>
          <?php if ($err = error_for('ma_vp')): ?>
            <span class="text-danger-ink font-label text-label-sm"><?= e($err) ?></span>
          <?php endif; ?>
        </div>

        <div class="flex flex-col gap-1.5">
          <label for="recipe-qty" class="font-section text-label-md text-ink-primary">Số lượng tạo ra <span class="text-danger-ink">*</span></label>
          <input id="recipe-qty" name="so_luong_tao" type="number" min="1" max="999" value="<?= e($qty) ?>" required class="w-full bg-page-bg border border-line-soft text-ink-primary px-4 py-2.5 rounded-xl font-mono text-mono tabular-nums focus:outline-none focus:border-emerald-action focus:ring-2 focus:ring-emerald-tint">
          <?php if ($err = error_for('so_luong_tao')): ?>
            <span class="text-danger-ink font-label text-label-sm"><?= e($err) ?></span>
          <?php endif; ?>
        </div>
      </div>

      <div class="lg:col-span-7 flex flex-col gap-1.5">
        <label for="recipe-guide" class="font-section text-label-md text-ink-primary">Hướng dẫn chế tạo</label>
        <textarea id="recipe-guide" name="ghi_chu" rows="5" placeholder="Ví dụ: Đặt 2 Thỏi Sắt và 1 Ván Gỗ vào bàn chế tạo..." class="w-full bg-page-bg border border-line-soft text-ink-primary placeholder:text-ink-secondary px-4 py-2.5 rounded-xl font-body text-body-md focus:outline-none focus:border-emerald-action focus:ring-2 focus:ring-emerald-tint"><?= e($guide) ?></textarea>
      </div>
    </div>

    <!-- Nguyên liệu: bảng tóm tắt (trái) + bàn chế tạo 3x3 (phải) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      <div class="lg:col-span-7 flex flex-col gap-3">
        <div class="flex items-center justify-between gap-3 flex-wrap">
          <h2 class="font-section text-card-title text-ink-primary">Nguyên liệu</h2>
          <span class="font-body text-body-sm text-ink-secondary">Nhấn ô bên phải để chọn · chuột phải để xoá</span>
        </div>

        <?php if ($err = error_for('ingredients')): ?>
          <span class="bg-danger-tint text-danger-ink px-3 py-1 rounded-full font-label text-label-sm self-start"><?= e($err) ?></span>
        <?php endif; ?>

        <div class="overflow-x-auto border border-line-soft rounded-2xl bg-card-bg">
          <table class="w-full border-collapse text-left">
            <thead class="bg-table-alt border-b border-line-soft">
              <tr>
                <th scope="col" class="px-4 py-3 font-section text-label-sm uppercase tracking-wide text-ink-secondary">Nguyên liệu</th>
                <th scope="col" class="px-4 py-3 w-28 font-section text-label-sm uppercase tracking-wide text-ink-secondary">Số lượng</th>
                <th scope="col" class="px-4 py-3 w-36 font-section text-label-sm uppercase tracking-wide text-ink-secondary">Vị trí</th>
              </tr>
            </thead>
            <tbody data-ingredient-summary>
              <?php if ($summary === []): ?>
                <tr data-summary-empty>
                  <td colspan="3" class="px-4 py-8 text-center font-body text-body-md text-ink-secondary">
                    Chưa có nguyên liệu. Nhấn vào một ô của bàn chế tạo để chọn vật phẩm.
                  </td>
                </tr>
              <?php else: ?>
                <?php foreach ($summary as $line): ?>
                  <tr class="border-b border-line-soft last:border-0">
                    <td class="px-4 py-3">
                      <img src="<?= e($line['image_url']) ?>" alt="<?= e($line['ten_vp']) ?>" class="w-8 h-8 rounded-lg object-cover border border-line-soft inline-block align-middle mr-2">
                      <span class="font-section text-label-md text-ink-primary align-middle"><?= e($line['ten_vp']) ?></span>
                    </td>
                    <td class="px-4 py-3">
                      <span class="font-mono text-mono tabular-nums text-ink-primary bg-common-tint px-2.5 py-1 rounded-full">×<?= (int) $line['so_luong'] ?></span>
                    </td>
                    <td class="px-4 py-3 font-mono text-mono text-ink-secondary tabular-nums"><?= e(implode(', ', $line['vi_tri'])) ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="lg:col-span-5 flex flex-col gap-3 relative">
        <div class="bg-page-bg border border-line-soft rounded-2xl px-4 py-2.5 text-center">
          <span class="font-section text-card-title text-ink-primary">Bàn chế tạo</span>
        </div>

        <div class="bg-page-bg border border-line-soft rounded-2xl p-5 flex items-center justify-center">
          <div id="crafting-slots" class="mc-gui-panel p-3" aria-label="Lưới bàn chế tạo 3x3">
            <div class="grid grid-cols-3 mc-gui-grid p-0.5">
              <?php for ($i = 1; $i <= 9; $i++): ?>
                <?php
                $cell = $slotState[$i] ?? null;
                $item = $cell !== null ? ($itemsById[(int) $cell['ma_vp']] ?? null) : null;
                ?>
                <button type="button"
                        data-slot="<?= $i ?>"
                        data-item-id="<?= $cell !== null ? (int) $cell['ma_vp'] : 0 ?>"
                        data-item-name="<?= $item !== null ? e($item['ten_vp']) : '' ?>"
                        data-item-image="<?= $item !== null ? e($item['image_url']) : '' ?>"
                        data-qty="<?= $cell !== null ? (int) $cell['so_luong'] : 1 ?>"
                        aria-label="Ô bàn chế tạo <?= $i ?>"
                        title="Nhấn để chọn vật phẩm, chuột phải để xoá"
                        class="w-12 h-12 md:w-16 md:h-16 mc-gui-slot p-1.5 relative flex items-center justify-center hover:brightness-110 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-action transition">
                  <?php if ($item !== null): ?>
                    <img src="<?= e($item['image_url']) ?>" alt="<?= e($item['ten_vp']) ?>" class="w-full h-full object-cover">
                    <span data-slot-count class="mc-gui-count absolute bottom-1 right-1.5 font-mono text-label-sm text-white font-bold<?= (int) $cell['so_luong'] > 1 ? '' : ' hidden' ?>"><?= (int) $cell['so_luong'] ?></span>
                  <?php endif; ?>
                </button>
              <?php endfor; ?>
            </div>
          </div>
        </div>

        <!-- Hidden inputs: mỗi ô đã chọn gửi ingredient_item[slot] + ingredient_qty[slot] -->
        <div data-slot-inputs class="hidden">
          <?php foreach ($slotState as $slot => $cell): ?>
            <?php if ($cell !== null): ?>
              <input type="hidden" name="ingredient_item[<?= (int) $slot ?>]" value="<?= (int) $cell['ma_vp'] ?>">
              <input type="hidden" name="ingredient_qty[<?= (int) $slot ?>]" value="<?= (int) $cell['so_luong'] ?>">
            <?php endif; ?>
          <?php endforeach; ?>
        </div>

        <!-- Popup chọn vật phẩm cho ô đang chọn (MH09C) -->
        <!-- Hộp thoại nổi, neo cao giữa màn hình để không bị đẩy xuống đáy trang. -->
        <div id="slot-picker" role="dialog" aria-modal="true" aria-labelledby="slot-picker-title" hidden
             class="picker-root fixed inset-0 z-50 flex items-start justify-center overflow-y-auto p-4 pt-[6vh] sm:pt-[10vh]">
          <!-- Lớp phủ: nhấn ra ngoài hộp thoại là đóng. -->
          <div class="picker-backdrop fixed inset-0 bg-ink-primary/50 backdrop-blur-sm" data-picker-close aria-hidden="true"></div>

          <div class="picker-panel relative w-full max-w-lg bg-card-bg border border-line-soft rounded-3xl shadow-2xl p-5 flex flex-col gap-3">
            <div class="flex items-center justify-between gap-3">
              <h2 id="slot-picker-title" class="font-section text-card-title text-ink-primary">Chọn vật phẩm cho ô <span data-picker-slot>1</span></h2>
              <span class="font-body text-body-sm text-ink-secondary hidden sm:inline">Nhấn ra ngoài để đóng</span>
            </div>

            <div class="grid grid-cols-12 gap-2.5 items-center">
              <div class="col-span-7 relative flex items-center">
                <span class="material-symbols-outlined text-card-title text-ink-secondary absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                <input type="search" data-picker-search placeholder="Tìm kiếm vật phẩm..." class="w-full bg-page-bg border border-line-soft text-ink-primary placeholder:text-ink-secondary pl-10 pr-3 py-2 rounded-xl font-body text-body-md focus:outline-none focus:border-emerald-action focus:ring-2 focus:ring-emerald-tint">
              </div>
              <div class="col-span-5">
                <select data-select data-picker-category aria-label="Lọc theo loại sản phẩm" class="w-full bg-page-bg border border-line-soft text-ink-primary px-3 py-2 rounded-xl font-body text-body-md focus:outline-none focus:border-emerald-action focus:ring-2 focus:ring-emerald-tint">
                  <option value="">Tất cả loại</option>
                  <?php foreach ($categories as $cat): ?>
                    <option value="<?= e($cat['label']) ?>" data-icon="<?= e($cat['icon_url']) ?>"><?= e($cat['label']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <div class="max-h-[50vh] sm:max-h-[420px] overflow-y-auto thin-scroll -mr-1 pr-1">
              <div class="grid grid-cols-5 gap-2" data-picker-grid>
                <?php foreach ($itemOptions as $it): ?>
                  <button type="button"
                          data-pick-id="<?= (int) $it['ma_vp'] ?>"
                          data-pick-name="<?= e($it['ten_vp']) ?>"
                          data-pick-image="<?= e($it['image_url']) ?>"
                          data-pick-cat="<?= e($it['category_label']) ?>"
                          title="<?= e($it['ten_vp']) ?>"
                          aria-label="<?= e($it['ten_vp']) ?>"
                          class="aspect-square rounded-xl overflow-hidden border border-line-soft bg-page-bg p-1 hover:border-emerald-action transition-colors">
                    <img src="<?= e($it['image_url']) ?>" alt="<?= e($it['ten_vp']) ?>" loading="lazy" class="w-full h-full object-cover rounded-lg">
                  </button>
                <?php endforeach; ?>
              </div>
              <p data-picker-empty class="hidden py-6 text-center font-body text-body-md text-ink-secondary">Không tìm thấy vật phẩm phù hợp.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="flex items-center justify-end gap-3">
    <a href="/admin/recipes" class="bg-card-bg border border-line-soft hover:bg-common-tint text-ink-primary px-6 py-2.5 rounded-xl font-section text-label-md shadow-sm transition-colors">Hủy</a>
    <?php if ($canPickOutput): ?>
      <button type="submit" class="bg-emerald-action hover:bg-emerald-hover text-white px-6 py-2.5 rounded-xl font-section text-label-md inline-flex items-center gap-2 shadow-sm transition-colors">
        <span class="material-symbols-outlined text-card-title" aria-hidden="true">check</span>
        <span>Lưu công thức</span>
      </button>
    <?php else: ?>
      <?php // Không còn vật phẩm nào chưa có công thức: chặn lưu để khỏi lỗi khó hiểu. ?>
      <button type="button" disabled title="Không còn vật phẩm nào chưa có công thức" class="bg-common-tint border border-line-soft text-ink-secondary px-6 py-2.5 rounded-xl font-section text-label-md inline-flex items-center gap-2 cursor-not-allowed opacity-70">
        <span class="material-symbols-outlined text-card-title" aria-hidden="true">check</span>
        <span>Lưu công thức</span>
      </button>
    <?php endif; ?>
  </div>
</form>

<script>
(function () {
  'use strict';

  var form = document.querySelector('[data-recipe-form]');
  if (!form) return;

  var grid      = document.getElementById('crafting-slots');
  var popup     = document.getElementById('slot-picker');
  var slotLabel = popup.querySelector('[data-picker-slot]');
  var search    = popup.querySelector('[data-picker-search]');
  var category  = popup.querySelector('[data-picker-category]');
  var tiles     = Array.prototype.slice.call(popup.querySelectorAll('[data-pick-id]'));
  var emptyMsg  = popup.querySelector('[data-picker-empty]');
  var inputBox  = form.querySelector('[data-slot-inputs]');
  var summary   = form.querySelector('[data-ingredient-summary]');
  var slots     = Array.prototype.slice.call(grid.querySelectorAll('[data-slot]'));
  var active    = null;
  var closing   = false; // đang chạy hiệu ứng đóng
  var closeTimer = null;
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Trạng thái mỗi ô: lấy từ data-* do server render.
  slots.forEach(function (btn) {
    btn._cell = Number(btn.dataset.itemId) > 0 ? {
      id: Number(btn.dataset.itemId),
      name: btn.dataset.itemName,
      image: btn.dataset.itemImage,
      qty: Number(btn.dataset.qty) || 1
    } : null;
  });

  function drawSlot(btn) {
    var cell = btn._cell;
    btn.innerHTML = '';

    if (!cell) {
      btn.dataset.itemId = 0;
      btn.dataset.itemName = '';
      btn.dataset.itemImage = '';
      btn.dataset.qty = 1;
      return;
    }

    var img = document.createElement('img');
    img.src = cell.image;
    img.alt = cell.name;
    img.className = 'w-full h-full object-cover';
    btn.appendChild(img);

    if (cell.qty > 1) {
      var count = document.createElement('span');
      count.dataset.slotCount = '';
      count.className = 'mc-gui-count absolute bottom-1 right-1.5 font-mono text-label-sm text-white font-bold';
      count.textContent = cell.qty;
      btn.appendChild(count);
    }

    btn.dataset.itemId = cell.id;
    btn.dataset.itemName = cell.name;
    btn.dataset.itemImage = cell.image;
    btn.dataset.qty = cell.qty;
    btn.title = cell.name + ' ×' + cell.qty + ' — nhấn để đổi, chuột phải để xoá';
  }

  // Bảng tóm tắt gộp theo vật phẩm (giống ingredients() phía server).
  function drawSummary() {
    var merged = {};
    var order = [];

    slots.forEach(function (btn) {
      var cell = btn._cell;
      if (!cell) return;

      if (!merged[cell.id]) {
        merged[cell.id] = { name: cell.name, image: cell.image, qty: 0, positions: [] };
        order.push(cell.id);
      }

      merged[cell.id].qty += cell.qty;
      merged[cell.id].positions.push(Number(btn.dataset.slot));
    });

    summary.innerHTML = '';

    if (order.length === 0) {
      var empty = document.createElement('tr');
      var emptyCell = document.createElement('td');
      emptyCell.colSpan = 3;
      emptyCell.className = 'px-4 py-8 text-center font-body text-body-md text-ink-secondary';
      emptyCell.textContent = 'Chưa có nguyên liệu. Nhấn vào một ô của bàn chế tạo để chọn vật phẩm.';
      empty.appendChild(emptyCell);
      summary.appendChild(empty);
      return;
    }

    // Sắp theo ô nhỏ nhất, giống thứ tự ingredients() phía server.
    order.sort(function (a, b) {
      return Math.min.apply(null, merged[a].positions) - Math.min.apply(null, merged[b].positions);
    });

    order.forEach(function (id) {
      var row = merged[id];
      var tr = document.createElement('tr');
      tr.className = 'border-b border-line-soft last:border-0';

      var tdItem = document.createElement('td');
      tdItem.className = 'px-4 py-3';
      var img = document.createElement('img');
      img.src = row.image;
      img.alt = row.name;
      img.className = 'w-8 h-8 rounded-lg object-cover border border-line-soft inline-block align-middle mr-2';
      tdItem.appendChild(img);
      var name = document.createElement('span');
      name.className = 'font-section text-label-md text-ink-primary align-middle';
      name.textContent = row.name;
      tdItem.appendChild(name);

      var tdQty = document.createElement('td');
      tdQty.className = 'px-4 py-3';
      var qtySpan = document.createElement('span');
      qtySpan.className = 'font-mono text-mono tabular-nums text-ink-primary bg-common-tint px-2.5 py-1 rounded-full';
      qtySpan.textContent = '×' + row.qty;
      tdQty.appendChild(qtySpan);

      var tdPos = document.createElement('td');
      tdPos.className = 'px-4 py-3 font-mono text-mono text-ink-secondary tabular-nums';
      tdPos.textContent = row.positions.join(', ');

      tr.appendChild(tdItem);
      tr.appendChild(tdQty);
      tr.appendChild(tdPos);
      summary.appendChild(tr);
    });
  }

  // Gửi lên server: mỗi ô một cặp input ẩn theo index ô.
  function syncInputs() {
    inputBox.innerHTML = '';

    slots.forEach(function (btn) {
      var cell = btn._cell;
      if (!cell) return;

      var slot = btn.dataset.slot;

      var item = document.createElement('input');
      item.type = 'hidden';
      item.name = 'ingredient_item[' + slot + ']';
      item.value = cell.id;
      inputBox.appendChild(item);

      var quantity = document.createElement('input');
      quantity.type = 'hidden';
      quantity.name = 'ingredient_qty[' + slot + ']';
      quantity.value = cell.qty;
      inputBox.appendChild(quantity);
    });
  }

  function refresh() {
    slots.forEach(drawSlot);
    drawSummary();
    syncInputs();
  }

  function highlightTile() {
    var cell = active ? active._cell : null;

    tiles.forEach(function (tile) {
      var chosen = !!cell && Number(tile.dataset.pickId) === cell.id;
      tile.classList.toggle('border-2', chosen);
      tile.classList.toggle('border-emerald-action', chosen);
      tile.classList.toggle('bg-emerald-tint/30', chosen);
      tile.classList.toggle('border', !chosen);
      tile.classList.toggle('border-line-soft', !chosen);
      tile.classList.toggle('bg-page-bg', !chosen);
    });
  }

  function openPicker(btn) {
    active = btn;
    slotLabel.textContent = btn.dataset.slot;

    highlightTile();

    // Mở lại: huỷ trạng thái đóng và chạy hiệu ứng thu phóng.
    if (closeTimer) { clearTimeout(closeTimer); closeTimer = null; }
    closing = false;
    popup.hidden = false;
    popup.classList.remove('is-closing');
    popup.classList.toggle('anim-in', !reduceMotion);

    // Đưa ô đang sửa vào tầm nhìn khi popup chiếm màn hình nhỏ.
    if (window.matchMedia('(max-width: 639px)').matches) {
      btn.scrollIntoView({ block: 'nearest' });
    } else {
      search.focus();
    }
  }

  function closePicker() {
    if (popup.hidden || closing) return;

    active = null;

    if (reduceMotion) {
      popup.hidden = true;
      popup.classList.remove('anim-in');
      return;
    }

    // Giữ hộp thoại trong DOM thêm một nhịp để chạy hiệu ứng thu nhỏ.
    closing = true;
    popup.classList.remove('anim-in');
    popup.classList.add('is-closing');

    closeTimer = setTimeout(function () {
      popup.hidden = true;
      popup.classList.remove('is-closing');
      closing = false;
      closeTimer = null;
    }, 160);
  }

  function applyFilter() {
    var q = (search.value || '').trim().toLowerCase();
    var cat = category.value || '';
    var visible = 0;

    tiles.forEach(function (tile) {
      var matchesName = !q || (tile.dataset.pickName || '').toLowerCase().indexOf(q) !== -1;
      var matchesCat = !cat || tile.dataset.pickCat === cat;
      var show = matchesName && matchesCat;
      tile.classList.toggle('hidden', !show);
      if (show) visible++;
    });

    emptyMsg.classList.toggle('hidden', visible > 0);
  }

  slots.forEach(function (btn) {
    btn.addEventListener('click', function () { openPicker(btn); });

    btn.addEventListener('contextmenu', function (e) {
      e.preventDefault();
      if (!btn._cell) return;

      btn._cell = null;
      if (active === btn) closePicker();
      refresh();
    });
  });

  tiles.forEach(function (tile) {
    tile.addEventListener('click', function () {
      if (!active) return;

      // Giữ số lượng đang có của ô; ô trống mặc định 1.
      var qty = active._cell ? active._cell.qty : 1;

      active._cell = {
        id: Number(tile.dataset.pickId),
        name: tile.dataset.pickName,
        image: tile.dataset.pickImage,
        qty: qty
      };

      refresh();
      highlightTile();
    });
  });

  search.addEventListener('input', applyFilter);
  category.addEventListener('change', applyFilter);

  // Nhấn vào lớp phủ (vùng ra ngoài hộp thoại) là đóng — áp dụng cho mọi kích thước.
  popup.querySelectorAll('[data-picker-close]').forEach(function (el) {
    el.addEventListener('click', closePicker);
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && !popup.hidden) closePicker();
  });

  // Chặn menu chuột phải mặc định trên cả lưới (tránh xoá nhầm ô trống).
  grid.addEventListener('contextmenu', function (e) { e.preventDefault(); });

  refresh();

  // Preview vật phẩm đầu ra (chỉ có ở form thêm mới; form sửa khoá đầu ra).
  var select = document.getElementById('recipe-output');
  var preview = document.getElementById('recipe-output-preview');
  if (select && preview) {
    select.addEventListener('change', function () {
      var opt = select.options[select.selectedIndex];
      if (opt && opt.dataset.image) preview.src = opt.dataset.image;
    });
  }
})();
</script>
