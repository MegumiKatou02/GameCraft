<?php
/**
 * @var string $content
 * @var string $appName
 */
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<?php require __DIR__ . '/../partials/head.php'; ?>
</head>
<body class="bg-page-bg text-ink-primary font-body antialiased relative">

  <div class="fixed inset-0 z-0 pointer-events-none">
    <div class="w-full h-full bg-gradient-to-b from-[#8EC9E8] via-[#B9DCEF] to-[#CFE7C4]"></div>
    <div class="absolute inset-0 bg-white/75"></div>
  </div>

  <div class="min-h-screen flex items-center justify-center p-4 md:p-8 relative z-10">
    <main class="w-full max-w-md flex flex-col gap-5">
      <?php require __DIR__ . '/../partials/flash.php'; ?>
      <?= $content ?>
    </main>
  </div>

  <script src="/assets/js/app.js" defer></script>
</body>
</html>
