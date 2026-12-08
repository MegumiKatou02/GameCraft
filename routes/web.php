<?php

declare(strict_types=1);

/**
 * Định nghĩa route.
 *
 * @var App\Core\Router $router
 */

use App\Controllers\Admin\CategoryController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\ItemController as AdminItemController;
use App\Controllers\Admin\LoginController;
use App\Controllers\Admin\RecipeController as AdminRecipeController;
use App\Controllers\HomeController;
use App\Controllers\ItemController;
use App\Controllers\RecipeController;
use App\Core\Auth;

// ---------- Public ----------
$router->get('/', [HomeController::class, 'index']);
$router->get('/items', [ItemController::class, 'index']);
$router->get('/items/{id}', [ItemController::class, 'show']);
$router->get('/recipes', [RecipeController::class, 'index']);
$router->get('/recipes/{id}', [RecipeController::class, 'show']);

// ---------- Admin: đăng nhập (không cần middleware) ----------
$router->get('/admin/login', [LoginController::class, 'showLogin']);
$router->post('/admin/login', [LoginController::class, 'login']);
$router->post('/admin/logout', [LoginController::class, 'logout']);

// ---------- Admin: yêu cầu đăng nhập ----------
$router->group('/admin', [[Auth::class, 'requireAdmin']], static function ($router): void {
    $router->get('/', [DashboardController::class, 'index']);

    // Vật phẩm
    $router->get('/items', [AdminItemController::class, 'index']);
    $router->get('/items/create', [AdminItemController::class, 'create']);
    $router->post('/items', [AdminItemController::class, 'store']);
    $router->get('/items/{id}/edit', [AdminItemController::class, 'edit']);
    $router->post('/items/{id}', [AdminItemController::class, 'update']);
    $router->post('/items/{id}/delete', [AdminItemController::class, 'destroy']);
    $router->post('/items/{id}/visibility', [AdminItemController::class, 'toggleVisibility']);

    // Công thức
    $router->get('/recipes', [AdminRecipeController::class, 'index']);
    $router->get('/recipes/create', [AdminRecipeController::class, 'create']);
    $router->post('/recipes', [AdminRecipeController::class, 'store']);
    $router->get('/recipes/{id}/edit', [AdminRecipeController::class, 'edit']);
    $router->post('/recipes/{id}', [AdminRecipeController::class, 'update']);
    $router->post('/recipes/{id}/delete', [AdminRecipeController::class, 'destroy']);

    // Loại vật phẩm
    $router->get('/categories', [CategoryController::class, 'index']);
    $router->post('/categories', [CategoryController::class, 'store']);
    $router->get('/categories/{id}/edit', [CategoryController::class, 'edit']);
    $router->post('/categories/{id}', [CategoryController::class, 'update']);
    $router->post('/categories/{id}/delete', [CategoryController::class, 'destroy']);
});
