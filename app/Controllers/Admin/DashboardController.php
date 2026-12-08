<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Database;

final class DashboardController extends Controller
{
    public function index(): void
    {
        $this->redirect('/admin/items');
    }
}
