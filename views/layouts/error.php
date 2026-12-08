<?php
/**
 * Layout riêng cho trang lỗi (404 / 500).
 *
 * Là một tài liệu HTML đầy đủ (giống layouts/app.php) nhưng cố ý không dùng
 * header/nav và không đọc dữ liệu từ database — nhờ vậy trang lỗi vẫn hiển
 * thị đúng kể cả khi nguyên nhân sự cố nằm ở tầng dữ liệu.
 *
 * @var string $content
 * @var string $appName
 * @var string $title
 */
$appName = $appName ?? 'GameCraft';
$title   = $title ?? 'Lỗi';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<?php require __DIR__ . '/../partials/head.php'; ?>
<meta name="robots" content="noindex">
</head>
<body class="bg-page-bg text-ink-primary font-body antialiased relative">

  <!-- Nền phong cảnh giống trang chủ, để trang lỗi vẫn đúng nhận diện thương hiệu -->
  <div class="fixed inset-0 z-0 pointer-events-none">
    <img src="/assets/img/bg/background1.jpg" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover">
    <div class="w-full h-full bg-gradient-to-b from-[#8EC9E8] via-[#B9DCEF] to-[#CFE7C4]"></div>
    <div class="absolute inset-0 bg-white/75"></div>
  </div>

  <div class="min-h-screen flex flex-col relative z-10">
    <main class="flex-1 flex items-center justify-center px-4 py-10 md:py-14">
      <?= $content ?>
    </main>

    <!-- Dải cỏ – đất giống các trang khác -->
    <footer class="site-footer" aria-hidden="true"></footer>
  </div>

  <script src="/assets/js/app.js" defer></script>
</body>
</html>
