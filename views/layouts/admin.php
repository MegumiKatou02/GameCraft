<?php
/**
 * @var string $content
 * @var string $appName
 * @var array|null $authUser
 */
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$isItems      = str_starts_with($path, '/admin/items');
$isRecipes    = str_starts_with($path, '/admin/recipes');
$isCategories = str_starts_with($path, '/admin/categories');
$navClass = static fn (bool $active): string => $active
    ? 'bg-emerald-action text-white shadow-sm'
    : 'text-white/90 hover:bg-white/15 hover:text-white';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<?php require __DIR__ . '/../partials/head.php'; ?>
<script>
  // Hiện đúng trạng thái sidebar đã lưu ngay từ khung hình đầu tiên, tránh
  // nháy rộng-rồi-co khi chuyển trang. app.js gỡ lớp này khi khởi tạo rồi
  // tự quản lý trạng thái.
  (function () {
    try {
      if (localStorage.getItem('gamecraft:admin-sidebar-collapsed') === 'true') {
        document.documentElement.classList.add('sidebar-collapsed-pending');
      }
    } catch (err) {}
  })();
</script>
</head>
<body class="bg-page-bg text-ink-primary font-body antialiased relative">

  <div class="fixed inset-0 z-0 pointer-events-none">
    <div class="w-full h-full bg-gradient-to-b from-[#8EC9E8] via-[#B9DCEF] to-[#CFE7C4]"></div>
    <div class="absolute inset-0 bg-white/75"></div>
  </div>

  <div class="min-h-screen flex relative z-10">

    <!-- Sidebar: nhấn logo hoặc tên GameCraft để thu gọn / mở rộng -->
    <aside id="admin-sidebar" data-collapsed="false"
           class="admin-sidebar sticky top-0 h-screen self-start overflow-hidden shrink-0 border-r border-line-soft shadow-md flex flex-col">
        <img src="/assets/img/bg/background2.jpg" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover">
        <!--<div class="absolute inset-0 bg-gradient-to-b from-[#2E5E2A] to-[#4C7F3A]"></div>-->
      <div class="relative z-10 flex-1 flex flex-col justify-between bg-gradient-to-b from-ink-primary/90 via-ink-primary/85 to-emerald-ink/90">
        <div>
          <button id="sidebar-toggle" type="button" aria-expanded="true" aria-controls="admin-sidebar"
                  aria-label="Thu gọn hoặc mở rộng thanh bên" title="Nhấn để thu gọn / mở rộng thanh bên"
                  class="sidebar-header w-full h-24 px-5 border-b border-white/15 flex items-center gap-3 hover:bg-white/5 focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-white/40 transition-colors cursor-pointer">
            <?php $size = 'w-10 h-10'; $class = 'drop-shadow-md'; require __DIR__ . '/../partials/logo.php'; ?>
            <span data-sidebar-label class="font-section text-section text-white tracking-wide whitespace-nowrap"><?= e($appName) ?></span>
          </button>

          <nav aria-label="Menu quản trị" class="sidebar-nav p-4 flex flex-col gap-2">
            <a href="/admin/items" data-nav-item title="Quản lý vật phẩm" aria-label="Quản lý vật phẩm" class="px-4 py-2.5 rounded-full font-section text-label-md flex items-center gap-2.5 transition-colors <?= $navClass($isItems) ?>" <?= $isItems ? 'aria-current="page"' : '' ?>>
              <span class="material-symbols-outlined text-card-title shrink-0" aria-hidden="true">inventory_2</span>
              <span data-sidebar-label class="whitespace-nowrap">Quản lý vật phẩm</span>
            </a>
            <a href="/admin/recipes" data-nav-item title="Quản lý công thức" aria-label="Quản lý công thức" class="px-4 py-2.5 rounded-full font-section text-label-md flex items-center gap-2.5 transition-colors <?= $navClass($isRecipes) ?>" <?= $isRecipes ? 'aria-current="page"' : '' ?>>
              <span class="material-symbols-outlined text-card-title shrink-0" aria-hidden="true">menu_book</span>
              <span data-sidebar-label class="whitespace-nowrap">Quản lý công thức</span>
            </a>
            <a href="/admin/categories" data-nav-item title="Quản lý loại vật phẩm" aria-label="Quản lý loại vật phẩm" class="px-4 py-2.5 rounded-full font-section text-label-md flex items-center gap-2.5 transition-colors <?= $navClass($isCategories) ?>" <?= $isCategories ? 'aria-current="page"' : '' ?>>
              <span class="material-symbols-outlined text-card-title shrink-0" aria-hidden="true">category</span>
              <span data-sidebar-label class="whitespace-nowrap">Quản lý loại vật phẩm</span>
            </a>
          </nav>
        </div>

        <div class="sidebar-footer p-4 border-t border-white/15 flex flex-col gap-3">
          <div class="sidebar-pill bg-white/15 px-4 py-2.5 rounded-xl flex items-center gap-2.5" title="<?= e($authUser['ten_dang_nhap'] ?? 'admin') ?>">
            <!--<span class="material-symbols-outlined text-card-title text-white shrink-0" aria-hidden="true">account_circle</span>-->
            <img src="/assets/img/logo/Minecraft_Steve_Face.jpg" alt="" aria-hidden="true" class="w-4 h-4 object-cover shrink-0">
            <span data-sidebar-label class="font-label text-label-md text-white whitespace-nowrap"><?= e($authUser['ten_dang_nhap'] ?? 'admin') ?></span>
          </div>
          <a href="/" title="Xem trang web" aria-label="Xem trang web" class="sidebar-pill bg-card-bg hover:bg-common-tint text-ink-primary w-full px-4 py-2.5 rounded-full font-section text-label-md inline-flex items-center justify-center gap-2 shadow-md transition-colors">
            <span class="material-symbols-outlined text-card-title shrink-0" aria-hidden="true">public</span>
            <span data-sidebar-label class="whitespace-nowrap">Xem trang web</span>
          </a>
          <form action="/admin/logout" method="post">
            <?= csrf_field() ?>
            <button type="submit" title="Đăng xuất" aria-label="Đăng xuất" class="sidebar-pill bg-card-bg hover:bg-common-tint text-ink-primary w-full px-4 py-2.5 rounded-full font-section text-label-md inline-flex items-center justify-center gap-2 shadow-md transition-colors">
              <span class="material-symbols-outlined text-card-title shrink-0" aria-hidden="true">logout</span>
              <span data-sidebar-label class="whitespace-nowrap">Đăng xuất</span>
            </button>
          </form>
        </div>
      </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
      <?php require __DIR__ . '/../partials/flash.php'; ?>
      <main class="flex-1 px-4 md:px-8 py-6 flex flex-col gap-4">
        <div class="w-full flex flex-col gap-4">
          <?= $content ?>
        </div>
      </main>
    </div>
  </div>

  <script src="/assets/js/app.js?v=<?= @filemtime(dirname(__DIR__, 2) . '/public/assets/js/app.js') ?: '1' ?>" defer></script>
</body>
</html>
