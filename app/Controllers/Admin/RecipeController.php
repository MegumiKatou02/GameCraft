<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Validator;
use App\Repositories\CategoryRepository;
use App\Repositories\ItemRepository;
use App\Repositories\RecipeRepository;

final class RecipeController extends Controller
{
    private RecipeRepository $recipes;

    private ItemRepository $items;

    public function __construct()
    {
        $this->recipes = new RecipeRepository();
        $this->items = new ItemRepository();
    }

    public function index(): void
    {
        $filters = [
            'keyword'  => trim((string) ($_GET['q'] ?? '')),
            'category' => isset($_GET['loai']) ? (int) $_GET['loai'] : 0,
        ];

        $page   = max(1, (int) ($_GET['page'] ?? 1));
        $result = $this->recipes->paginate($filters, $page, 10);

        $this->render('admin/recipes/index', [
            'title'      => 'Quản lý công thức',
            'recipes'    => $result['rows'],
            'total'      => $result['total'],
            'page'       => $result['page'],
            'pages'      => $result['pages'],
            'filters'    => $filters,
            'categories' => (new CategoryRepository())->all(),
        ], 'layouts/admin');
    }

    public function create(): void
    {
        $this->renderForm(null);
    }

    public function edit(string $id): void
    {
        $recipe = $this->recipes->find((int) $id);

        if ($recipe === null) {
            $this->flashError('Không tìm thấy công thức.');
            $this->redirect('/admin/recipes');
        }

        $this->renderForm($recipe);
    }

    public function store(): void
    {
        $this->guardCsrf();
        $this->persist(null);
    }

    public function update(string $id): void
    {
        $this->guardCsrf();
        $this->persist((int) $id);
    }

    public function destroy(string $id): void
    {
        $this->guardCsrf();

        $recipe = $this->recipes->find((int) $id);

        if ($recipe === null) {
            $this->flashError('Không tìm thấy công thức.');
            $this->redirect('/admin/recipes');
        }

        $this->recipes->delete((int) $id);
        $this->flashSuccess("Đã xóa công thức của \"{$recipe['ten_vp']}\".");
        $this->redirect('/admin/recipes');
    }

    private function renderForm(?array $recipe): void
    {
        // Nguyên liệu: mọi vật phẩm, kể cả loại đã có công thức (có thể dùng làm
        // nguyên liệu cho công thức khác, ví dụ Thỏi sắt → Kiếm sắt).
        $itemOptions = $this->items->allSimple();

        // Đầu ra: khi THÊM mới chỉ những vật phẩm CHƯA có công thức. Khi SỬA,
        // đầu ra bị khoá theo công thức đang mở nên không cần danh sách chọn.
        $outputOptions = $recipe === null
            ? $this->items->allSimple(withoutRecipe: true)
            : [];

        // Trạng thái bàn chế tạo 3x3: mỗi ô 1..9 => ['ma_vp'=>int,'so_luong'=>int] hoặc null.
        $slotState = array_fill(1, 9, null);

        if ($recipe !== null) {
            $slotState = $this->recipes->slots($recipe['ma_ct']);
        }

        // Khi validate thất bại, khôi phục đúng bàn chế tạo admin vừa nhập.
        // Đọc trước khi View::render tiêu thụ '_old'.
        $old = Session::get('_old', []);
        if (array_key_exists('slots', (array) $old)) {
            // Bản nháp thay thế hoàn toàn trạng thái DB (kể cả những ô đã bị xoá).
            $slotState = array_fill(1, 9, null);

            foreach ((array) $old['slots'] as $line) {
                $slot = (int) (($line['vi_tri'][0] ?? 0));

                if ($slot >= 1 && $slot <= 9) {
                    $slotState[$slot] = [
                        'ma_vp'    => (int) $line['ma_vp'],
                        // Kẹp lại để ô luôn hiển thị hợp lệ, kể cả khi bản nháp có số lượng sai.
                        'so_luong' => max(1, min(999, (int) $line['so_luong'])),
                    ];
                }
            }
        }

        // Bảng tóm tắt bên trái (gộp theo vật phẩm) dựng từ chính trạng thái ô.
        $itemsById = [];
        foreach ($itemOptions as $opt) {
            $itemsById[(int) $opt['ma_vp']] = $opt;
        }

        $summary = [];
        foreach ($slotState as $slot => $cell) {
            if ($cell === null) {
                continue;
            }

            $id = (int) $cell['ma_vp'];
            $summary[$id] ??= [
                'ma_vp'    => $id,
                'ten_vp'   => $itemsById[$id]['ten_vp'] ?? ('#' . $id),
                'image_url' => $itemsById[$id]['image_url'] ?? '/assets/img/items/crafting_table.png',
                'so_luong' => 0,
                'vi_tri'   => [],
            ];
            $summary[$id]['so_luong'] += (int) $cell['so_luong'];
            $summary[$id]['vi_tri'][] = $slot;
        }

        $this->render('admin/recipes/form', [
            'title'         => $recipe ? 'Sửa công thức: ' . $recipe['ten_vp'] : 'Thêm công thức',
            'recipe'        => $recipe,
            'itemOptions'   => $itemOptions,
            'outputOptions' => $outputOptions,
            // Đầu ra của công thức đang sửa (hydrate từ itemOptions để có image_url).
            'outputItem'    => $recipe !== null ? ($itemsById[(int) $recipe['ma_vp']] ?? null) : null,
            'categories'    => (new CategoryRepository())->all(),
            'slotState'     => $slotState,
            'summary'       => array_values($summary),
        ], 'layouts/admin');
    }

    private function persist(?int $id): void
    {
        $qty   = (int) $this->input('so_luong_tao');
        $guide = $this->input('ghi_chu');

        // Đầu ra: khi sửa công thức, đầu ra bị khoá — luôn dùng vật phẩm của
        // công thức đang mở, bỏ qua ma_vp trong POST (kể cả khi bị sửa tay).
        if ($id !== null) {
            $recipe = $this->recipes->find($id);

            if ($recipe === null) {
                $this->flashError('Không tìm thấy công thức.');
                $this->redirect('/admin/recipes');
            }

            $outputId = (int) $recipe['ma_vp'];
        } else {
            $outputId = (int) $this->input('ma_vp');
        }

        $validator = (new Validator($_POST))
            ->integer('so_luong_tao', 1, 999, 'Số lượng tạo ra')
            ->maxLength('ghi_chu', 2000, 'Hướng dẫn chế tạo');

        if ($this->items->find($outputId, false) === null) {
            $validator->addError('ma_vp', 'Vật phẩm đầu ra không hợp lệ.');
        }

        // Thêm mới: vật phẩm đã có công thức thì không tạo thêm được nữa.
        if ($id === null && $this->recipes->outputUsed($outputId)) {
            $validator->addError('ma_vp', 'Vật phẩm này đã có công thức. Hãy sửa công thức hiện có thay vì tạo mới.');
        }

        // ----- Đọc nguyên liệu theo từng ô của bàn chế tạo -----
        // Form gửi mảng index 1..9: ingredient_item[3], ingredient_qty[3]...
        $lines = [];
        $restoreSlots = []; // mọi ô admin đã đặt vật phẩm, kể cả ô có lỗi
        $rawItems = (array) ($_POST['ingredient_item'] ?? []);
        $rawQty   = (array) ($_POST['ingredient_qty'] ?? []);

        foreach ($rawItems as $slot => $itemId) {
            $slot   = (int) $slot;
            $itemId = (int) $itemId;
            $slotQty = (int) ($rawQty[$slot] ?? 0);

            if ($itemId === 0) {
                continue; // ô trống
            }

            if ($slot < 1 || $slot > 9) {
                $validator->addError('ingredients', 'Vị trí ô không hợp lệ (chỉ nhận 1–9).');
                continue;
            }

            $restoreSlots[] = ['ma_vp' => $itemId, 'so_luong' => $slotQty, 'vi_tri' => [$slot]];

            if ($this->items->find($itemId, false) === null) {
                $validator->addError('ingredients', 'Một nguyên liệu đã chọn không hợp lệ.');
                continue;
            }

            // Số lượng giờ là số vật phẩm đặt ở MỖI ô.
            if ($slotQty < 1 || $slotQty > 999) {
                $validator->addError('ingredients', 'Số lượng mỗi ô phải từ 1 đến 999.');
                continue;
            }

            $lines[] = ['ma_vp' => $itemId, 'so_luong' => $slotQty, 'vi_tri' => [$slot]];
        }

        if ($lines === []) {
            $validator->addError('ingredients', 'Công thức cần ít nhất một nguyên liệu.');
        }

        if ($validator->fails()) {
            $this->withErrors($validator->errors(), [
                'ma_vp'        => (string) $outputId,
                'so_luong_tao' => (string) $qty,
                'ghi_chu'      => $guide,
                'slots'        => $restoreSlots,
            ]);
            $this->flashError((string) $validator->firstError());
            $this->redirect($id ? "/admin/recipes/{$id}/edit" : '/admin/recipes/create');
        }

        $data = [
            'ma_vp'        => $outputId,
            'so_luong_tao' => $qty,
            'ghi_chu'      => $guide,
            'ma_tk'        => Auth::id(),
            'lines'        => $lines,
        ];

        if ($id === null) {
            $this->recipes->create($data);
            $this->flashSuccess('Đã tạo công thức chế tạo.');
        } else {
            $this->recipes->update($id, $data);
            $this->flashSuccess('Đã cập nhật công thức chế tạo.');
        }

        $this->redirect('/admin/recipes');
    }
}
