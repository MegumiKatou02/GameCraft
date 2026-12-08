<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\CategoryRepository;
use App\Repositories\ItemRepository;

final class HomeController extends Controller
{
    public function index(): void
    {
        $items      = new ItemRepository();
        $categories = new CategoryRepository();

        $activeCategory = isset($_GET['loai']) ? (int) $_GET['loai'] : 0;
        $keyword        = trim((string) ($_GET['q'] ?? ''));

        // Trang chủ mặc định: 5 thẻ mới cập nhật + 5 thẻ nổi bật (không trùng).
        $featured = ($activeCategory > 0 || $keyword !== '')
            ? $items->paginate([
                'category' => $activeCategory,
                'keyword'  => $keyword,
                'order'    => 'featured',
            ], 1, 10)['rows']
            : $items->featured(5, 5);

        $this->render('home/index', [
            'title'          => 'Trang chủ',
            'featured'       => $featured,
            'categories'     => $categories->all(),
            'activeCategory' => $activeCategory,
            'keyword'        => $keyword,
            'totalVisible'   => $items->countVisible(),
        ]);
    }
}
