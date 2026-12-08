<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\CategoryRepository;
use App\Repositories\ItemRepository;
use App\Repositories\RecipeRepository;

final class RecipeController extends Controller
{
    public function index(): void
    {
        $repo = new RecipeRepository();

        $filters = [
            'keyword'  => trim((string) ($_GET['q'] ?? '')),
            'category' => isset($_GET['loai']) ? (int) $_GET['loai'] : 0,
            'rarity'   => (string) ($_GET['do_hiem'] ?? ''),
        ];

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 15;   // chia hết cho lưới 5 cột ở màn hình rộng (3 hàng đầy), như trang vật phẩm
        $result = $repo->paginate($filters, $page, $perPage);

        $this->render('recipes/index', [
            'title'      => 'Công thức chế tạo',
            'recipes'    => $result['rows'],
            'total'      => $result['total'],
            'page'       => $result['page'],
            'pages'      => $result['pages'],
            'filters'    => $filters,
            'categories' => (new CategoryRepository())->all(),
            'rarities'   => ItemRepository::RARITIES,
        ]);
    }

    public function show(string $id): void
    {
        $repo   = new RecipeRepository();
        $recipe = $repo->find((int) $id);

        if ($recipe === null) {
            $this->notFound('Công thức bạn tìm không tồn tại hoặc đã bị gỡ khỏi hệ thống.');
            return;
        }

        $itemRepo = new ItemRepository();
        $item = $itemRepo->find($recipe['ma_vp'], false);

        $this->render('recipes/show', [
            'title'       => 'Công thức: ' . $recipe['ten_vp'],
            'recipe'      => $recipe,
            'item'        => $item,
            'ingredients' => $repo->ingredients($recipe['ma_ct']),
            'grid'        => $repo->grid($recipe['ma_ct']),
            'related'     => $item ? $itemRepo->related($item['ma_vp'], $item['ma_loai'], 5) : [],
        ]);
    }
}
