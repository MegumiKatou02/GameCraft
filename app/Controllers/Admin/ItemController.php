<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Auth;
use App\Core\Upload;
use App\Core\Validator;
use App\Repositories\CategoryRepository;
use App\Repositories\ItemRepository;
use App\Repositories\RecipeRepository;

final class ItemController extends Controller
{
    private ItemRepository $items;

    private CategoryRepository $categories;

    public function __construct()
    {
        $this->items = new ItemRepository();
        $this->categories = new CategoryRepository();
    }

    public function index(): void
    {
        $filters = [
            'keyword'  => trim((string) ($_GET['q'] ?? '')),
            'category' => isset($_GET['loai']) ? (int) $_GET['loai'] : 0,
            'rarity'   => (string) ($_GET['do_hiem'] ?? ''),
            'visible'  => isset($_GET['hien_thi']) && $_GET['hien_thi'] !== '' ? (int) $_GET['hien_thi'] : '',
        ];

        $page   = max(1, (int) ($_GET['page'] ?? 1));
        $result = $this->items->paginate($filters, $page, 10, false);

        $this->render('admin/items/index', [
            'title'      => 'Quản lý vật phẩm',
            'items'      => $result['rows'],
            'total'      => $result['total'],
            'page'       => $result['page'],
            'pages'      => $result['pages'],
            'filters'    => $filters,
            'categories' => $this->categories->all(),
            'rarities'   => ItemRepository::RARITIES,
        ], 'layouts/admin');
    }

    public function create(): void
    {
        $this->renderForm(null);
    }

    public function edit(string $id): void
    {
        $item = $this->items->find((int) $id, false);

        if ($item === null) {
            $this->flashError('Không tìm thấy vật phẩm.');
            $this->redirect('/admin/items');
        }

        $this->renderForm($item);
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

        $itemId = (int) $id;
        $item   = $this->items->find($itemId, false);

        if ($item === null) {
            $this->flashError('Không tìm thấy vật phẩm.');
            $this->redirect('/admin/items');
        }

        if ((new RecipeRepository())->findByItem($itemId) !== null) {
            $this->flashError("Vật phẩm \"{$item['ten_vp']}\" đã có công thức chế tạo nên không thể xóa. Hãy chuyển sang trạng thái Ẩn.");
            $this->redirect('/admin/items');
        }

        $used = $this->items->usedInRecipes($itemId);

        if ($used > 0) {
            $this->flashError("Vật phẩm \"{$item['ten_vp']}\" đang được dùng làm nguyên liệu ở {$used} ô chế tạo nên không thể xóa. Hãy chuyển sang trạng thái Ẩn.");
            $this->redirect('/admin/items');
        }

        $this->items->delete($itemId);
        $this->flashSuccess("Đã xóa vật phẩm \"{$item['ten_vp']}\".");
        $this->redirect('/admin/items');
    }

    public function toggleVisibility(string $id): void
    {
        $this->guardCsrf();

        $item = $this->items->find((int) $id, false);

        if ($item === null) {
            $this->flashError('Không tìm thấy vật phẩm.');
            $this->redirect('/admin/items');
        }

        $this->items->setVisible($item['ma_vp'], !$item['hien_thi']);
        $this->flashSuccess($item['hien_thi']
            ? "Đã ẩn vật phẩm \"{$item['ten_vp']}\"."
            : "Đã hiển thị vật phẩm \"{$item['ten_vp']}\".");

        $this->redirect($_SERVER['HTTP_REFERER'] ?? '/admin/items');
    }

    private function renderForm(?array $item): void
    {
        $this->render('admin/items/form', [
            'title'      => $item ? 'Sửa vật phẩm' : 'Thêm vật phẩm',
            'item'       => $item,
            'categories' => $this->categories->all(),
            'rarities'   => ItemRepository::RARITIES,
        ], 'layouts/admin');
    }

    private function persist(?int $id): void
    {
        $data = [
            'ten_vp'    => $this->input('ten_vp'),
            'ma_loai'   => (int) $this->input('ma_loai'),
            'do_hiem'   => $this->input('do_hiem'),
            'mo_ta'     => $this->input('mo_ta'),
            'hien_thi'  => isset($_POST['hien_thi']) ? 1 : 0,
            'hinh_anh'  => null,
            'ma_tk'     => Auth::id(),
        ];

        $validator = (new Validator($_POST))
            ->required('ten_vp', 'Tên vật phẩm')
            ->maxLength('ten_vp', 150, 'Tên vật phẩm')
            ->maxLength('mo_ta', 2000, 'Mô tả')
            ->in('do_hiem', array_keys(ItemRepository::RARITIES), 'Độ hiếm');

        if ($this->categories->find($data['ma_loai']) === null) {
            $validator->addError('ma_loai', 'Loại vật phẩm không hợp lệ.');
        }

        if ($this->items->nameExists($data['ten_vp'], $id)) {
            $validator->addError('ten_vp', 'Tên vật phẩm đã tồn tại.');
        }

        // Ảnh kéo thả / chọn từ máy: lưu vào thư mục sprite, tên tệp an toàn.
        $uploaded = $this->storeUploadedImage($data['ten_vp']);

        if ($uploaded['error'] !== null) {
            $validator->addError('hinh_anh', $uploaded['error']);
        }

        if ($validator->fails()) {
            // Form còn lỗi khác: bỏ ảnh vừa lưu để không để lại tệp mồ côi.
            $this->discardUpload($uploaded['filename']);
            $this->withErrors($validator->errors(), $data);
            $this->flashError((string) $validator->firstError());
            $this->redirect($id ? "/admin/items/{$id}/edit" : '/admin/items/create');
        }

        // Ưu tiên ảnh vừa tải lên; sau đó ảnh chọn từ thư viện; cuối cùng giữ ảnh cũ.
        $existing = $id ? $this->items->find($id, false) : null;
        $data['hinh_anh'] = $uploaded['filename']
            ?: ($this->input('hinh_anh') ?: ($existing['hinh_anh'] ?? null));

        if ($id === null) {
            $this->items->create($data);
            $this->flashSuccess("Đã thêm vật phẩm \"{$data['ten_vp']}\".");
        } else {
            $this->items->update($id, $data);
            $this->flashSuccess("Đã cập nhật vật phẩm \"{$data['ten_vp']}\".");
        }

        $this->redirect('/admin/items');
    }

    /**
     * Nhận ảnh từ input kéo thả (name="hinh_anh_file") và lưu vào thư mục sprite.
     *
     * @return array{filename:?string, error:?string}
     */
    private function storeUploadedImage(string $itemName): array
    {
        $file = $_FILES['hinh_anh_file'] ?? null;

        if (!is_array($file)) {
            return ['filename' => null, 'error' => null];
        }

        $result = Upload::image(
            $file,
            (string) config('upload.dir'),
            (array) config('upload.mimes'),
            (int) config('upload.max_bytes'),
            $this->uploadBaseName($file, $itemName)
        );

        return $result;
    }

    /** Xóa tệp vừa tải lên nếu form còn lỗi khác (tránh ảnh mồ côi). */
    private function discardUpload(?string $filename): void
    {
        if ($filename !== null && $filename !== '') {
            @unlink(rtrim((string) config('upload.dir'), '/\\') . DIRECTORY_SEPARATOR . $filename);
        }
    }

    /** Tên cơ sở cho tệp mới: tên tệp gốc, thiếu thì lấy tên vật phẩm. */
    private function uploadBaseName(array $file, string $itemName): string
    {
        $original = pathinfo((string) ($file['name'] ?? ''), PATHINFO_FILENAME);
        $original = trim($original, " \t\n\r\0\x0B");

        return $original !== '' ? $original : $itemName;
    }
}
