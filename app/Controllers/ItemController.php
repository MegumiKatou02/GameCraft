<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\CategoryRepository;
use App\Repositories\ItemRepository;

final class ItemController extends Controller
{
    public function index(): void
    {
        $repo       = new ItemRepository();
        $categories = new CategoryRepository();

        $filters = [
            'keyword'  => trim((string) ($_GET['q'] ?? '')),
            'category' => isset($_GET['loai']) ? (int) $_GET['loai'] : 0,
            'rarity'   => (string) ($_GET['do_hiem'] ?? ''),
        ];

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 15;   // chia hết cho lưới 5 cột ở màn hình rộng (3 hàng đầy)

        $result = $repo->paginate($filters, $page, $perPage, true);

        $this->render('items/index', [
            'title'      => 'Danh sách vật phẩm',
            'items'      => $result['rows'],
            'total'      => $result['total'],
            'page'       => $result['page'],
            'pages'      => $result['pages'],
            'filters'    => $filters,
            'categories' => $categories->all(),
            'rarities'   => ItemRepository::RARITIES,
        ]);
    }

    public function show(string $id): void
    {
        $repo = new ItemRepository();
        $item = $repo->find((int) $id, true);

        if ($item === null) {
            $this->notFound('Vật phẩm bạn tìm không tồn tại hoặc đã bị gỡ khỏi hệ thống.');
            return;
        }

        $recipeRepo = new \App\Repositories\RecipeRepository();
        $recipe = $recipeRepo->findByItem($item['ma_vp']);

        $this->render('items/show', [
            'title'     => $item['ten_vp'],
            'item'      => $item,
            'recipe'    => $recipe,
            'related'   => $repo->related($item['ma_vp'], $item['ma_loai'], 5),
        ]);
    }
}
