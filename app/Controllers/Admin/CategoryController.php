<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Validator;
use App\Repositories\CategoryRepository;

final class CategoryController extends Controller
{
    private CategoryRepository $categories;

    public function __construct()
    {
        $this->categories = new CategoryRepository();
    }

    public function index(): void
    {
        $this->render('admin/categories/index', [
            'title'      => 'Quản lý loại vật phẩm',
            'categories' => $this->categories->all(),
            'editing'    => isset($_GET['edit']) ? $this->categories->find((int) $_GET['edit']) : null,
        ], 'layouts/admin');
    }

    public function store(): void
    {
        $this->guardCsrf();

        $name = $this->input('ten_loai');
        $validator = (new Validator($_POST))->required('ten_loai', 'Tên loại vật phẩm')->maxLength('ten_loai', 100, 'Tên loại vật phẩm');

        if ($validator->fails()) {
            $this->withErrors($validator->errors(), ['ten_loai' => $name]);
            $this->flashError((string) $validator->firstError());
            $this->redirect('/admin/categories');
        }

        // Tên hiển thị ("Vũ khí") được chuẩn hoá thành slug ("vukhi") để khớp
        // cách dữ liệu seed lưu trong cột ten_loai.
        $slug = CategoryRepository::slugify($name);

        if ($slug === '') {
            $this->flashError('Tên loại vật phẩm không hợp lệ.');
            $this->redirect('/admin/categories');
        }

        if ($this->categories->nameExists($slug)) {
            $this->withErrors(['ten_loai' => 'Tên loại vật phẩm đã tồn tại.'], ['ten_loai' => $name]);
            $this->flashError('Tên loại vật phẩm đã tồn tại.');
            $this->redirect('/admin/categories');
        }

        $this->categories->create($slug);
        $this->flashSuccess("Đã thêm loại \"{$name}\".");
        $this->redirect('/admin/categories');
    }

    public function edit(string $id): void
    {
        $this->redirect('/admin/categories?edit=' . (int) $id);
    }

    public function update(string $id): void
    {
        $this->guardCsrf();

        $category = $this->categories->find((int) $id);

        if ($category === null) {
            $this->flashError('Không tìm thấy loại vật phẩm.');
            $this->redirect('/admin/categories');
        }

        $name = $this->input('ten_loai');

        if ($name === '') {
            $this->flashError('Vui lòng nhập tên loại vật phẩm.');
            $this->redirect('/admin/categories?edit=' . (int) $id);
        }

        // Lưu cùng dạng slug như lúc tạo mới và như dữ liệu seed.
        $slug = CategoryRepository::slugify($name);

        if ($slug === '') {
            $this->flashError('Tên loại vật phẩm không hợp lệ.');
            $this->redirect('/admin/categories?edit=' . (int) $id);
        }

        if ($this->categories->nameExists($slug, (int) $id)) {
            $this->flashError('Tên loại vật phẩm đã tồn tại.');
            $this->redirect('/admin/categories?edit=' . (int) $id);
        }

        $this->categories->update((int) $id, $slug);
        $this->flashSuccess("Đã cập nhật loại \"{$name}\".");
        $this->redirect('/admin/categories');
    }

    public function destroy(string $id): void
    {
        $this->guardCsrf();

        $category = $this->categories->find((int) $id);

        if ($category === null) {
            $this->flashError('Không tìm thấy loại vật phẩm.');
            $this->redirect('/admin/categories');
        }

        $count = $this->categories->countItems((int) $id);

        if ($count > 0) {
            $this->flashError("Không thể xóa loại \"{$category['label']}\" vì đang có {$count} vật phẩm.");
            $this->redirect('/admin/categories');
        }

        $this->categories->delete((int) $id);
        $this->flashSuccess("Đã xóa loại \"{$category['label']}\".");
        $this->redirect('/admin/categories');
    }
}
