<?php
/**
 * @var string $content
 * @var string $appName
 * @var array|null $authUser
 */
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$isHome    = $path === '/';
$isItems   = str_starts_with($path, '/items');
$isRecipes = str_starts_with($path, '/recipes');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<?php require __DIR__ . '/../partials/head.php'; ?>
</head>
<body class="bg-page-bg text-ink-primary font-body antialiased relative">

  <!-- Nền phong cảnh Overworld (giữ remote vì đây là ảnh AI của Stitch) -->
  <div class="fixed inset-0 z-0 pointer-events-none">
      <img src="/assets/img/bg/background1.jpg" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover">
    <div class="w-full h-full bg-gradient-to-b from-[#8EC9E8] via-[#B9DCEF] to-[#CFE7C4]"></div>
    <div class="absolute inset-0 bg-white/75"></div>
  </div>

  <div class="min-h-screen flex flex-col relative z-10">

    <!-- Header cao có nền Minecraft -->
    <header class="relative overflow-hidden border-b border-line-soft sticky top-0 z-30 shadow-md">
      <div class="absolute inset-0 bg-gradient-to-r from-[#2E5E2A] to-[#4C7F3A]"></div>
        <img src="/assets/img/bg/background2.jpg" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover">
      <div class="relative z-10 bg-gradient-to-r from-ink-primary/90 via-ink-primary/80 to-emerald-ink/85">
        <div class="w-full px-4 md:px-8 h-20 flex items-center justify-between gap-4 md:gap-3 lg:gap-6">
          <div class="flex items-center gap-4 md:gap-5 lg:gap-10">
            <a href="/" class="flex items-center gap-3.5" aria-label="GameCraft — Trang chủ">
              <?php $size = 'w-12 h-12'; $class = 'drop-shadow-md'; require __DIR__ . '/../partials/logo.php'; ?>
              <span class="font-section text-section text-white tracking-wide"><?= e($appName) ?></span>
            </a>

            <nav aria-label="Điều hướng chính" class="hidden md:flex items-center gap-1.5 lg:gap-2 shrink-0">
              <a href="/" class="px-3 lg:px-4 py-2 rounded-full font-section text-label-md whitespace-nowrap transition-colors <?= $isHome ? 'bg-emerald-action text-white shadow-sm' : 'text-white/90 hover:text-white hover:bg-white/15' ?>" <?= $isHome ? 'aria-current="page"' : '' ?>>
                Trang chủ
              </a>
              <a href="/items" class="px-3 lg:px-4 py-2 rounded-full font-section text-label-md whitespace-nowrap transition-colors <?= ($isItems && !$isHome) ? 'bg-emerald-action text-white shadow-sm' : 'text-white/90 hover:text-white hover:bg-white/15' ?>" <?= $isItems ? 'aria-current="page"' : '' ?>>
                Vật phẩm
              </a>
              <a href="/recipes" class="px-3 lg:px-4 py-2 rounded-full font-section text-label-md whitespace-nowrap transition-colors <?= $isRecipes ? 'bg-emerald-action text-white shadow-sm' : 'text-white/90 hover:text-white hover:bg-white/15' ?>" <?= $isRecipes ? 'aria-current="page"' : '' ?>>
                Công thức chế tạo
              </a>
            </nav>
          </div>

          <?php if (!empty($authUser)): ?>
            <a href="/admin" class="bg-emerald-action hover:bg-emerald-hover text-white px-4 py-2 rounded-full font-section text-label-md whitespace-nowrap shadow-md transition-colors inline-flex items-center gap-2">
              <!--<span class="material-symbols-outlined text-card-title" aria-hidden="true">dashboard</span>-->
              <img src="/assets/img/logo/Minecraft_Steve_Face.jpg" alt="" aria-hidden="true" class="w-4 h-4 object-cover shrink-0">
              <span class="hidden sm:inline">Quản trị</span>
            </a>
          <?php else: ?>
            <a href="/admin/login" class="bg-card-bg hover:bg-common-tint text-ink-primary px-4 lg:px-5 py-2 rounded-full font-section text-label-md whitespace-nowrap shadow-md transition-colors">
              Đăng nhập
            </a>
          <?php endif; ?>
        </div>
      </div>
    </header>

    <?php require __DIR__ . '/../partials/flash.php'; ?>

    <main class="flex-1 w-full">
      <?= $content ?>
    </main>
    <!-- Footer: chỉ hiển thị ảnh nền đất -->
    <footer class="site-footer mt-8 h-24" aria-hidden="true"></footer>
  </div>

  <script src="/assets/js/app.js?v=<?= @filemtime(dirname(__DIR__, 2) . '/public/assets/js/app.js') ?: '1' ?>" defer></script>
</body>
</html>
