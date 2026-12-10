<?php
/**
 * MH05 – Đăng nhập quản trị
 * @var string $appName
 */
?>
<section class="bg-card-bg border border-line-soft rounded-3xl shadow-lg p-8 flex flex-col gap-6">
  <header class="flex flex-col items-center text-center gap-2.5">
    <div class="flex items-center gap-3">
      <?php $size = 'w-11 h-11'; $class = 'drop-shadow-sm'; require __DIR__ . '/../partials/logo.php'; ?>
      <span class="font-section text-section text-ink-primary"><?= e($appName) ?></span>
    </div>
    <h1 class="font-section text-section text-ink-primary">Đăng nhập quản trị</h1>
    <p class="font-body text-body-md text-ink-secondary">Quản lý vật phẩm, công thức chế tạo và danh mục</p>
  </header>

  <form action="/admin/login" method="post" class="flex flex-col gap-4">
    <?= csrf_field() ?>

    <div class="flex flex-col gap-1.5">
      <label for="login-username" class="font-section text-label-md text-ink-primary">Tên đăng nhập</label>
      <input id="login-username" name="ten_dang_nhap" type="text" value="<?= old('ten_dang_nhap') ?>" autocomplete="username" required class="bg-page-bg border border-line-soft text-ink-primary px-4 py-2.5 rounded-xl font-body text-body-lg focus:outline-none focus:border-emerald-action focus:ring-2 focus:ring-emerald-tint">
    </div>

    <div class="flex flex-col gap-1.5">
      <label for="login-password" class="font-section text-label-md text-ink-primary">Mật khẩu</label>
      <div class="relative flex items-center">
        <input id="login-password" name="mat_khau" type="password" autocomplete="current-password" required class="bg-page-bg border border-line-soft text-ink-primary pl-4 pr-12 py-2.5 rounded-xl font-body text-body-lg w-full focus:outline-none focus:border-emerald-action focus:ring-2 focus:ring-emerald-tint">
        <button type="button" data-toggle-password aria-label="Hiện mật khẩu" class="absolute right-2.5 p-1.5 text-ink-secondary hover:text-ink-primary transition-colors">
          <span class="material-symbols-outlined text-card-title" aria-hidden="true">visibility</span>
        </button>
      </div>
    </div>

    <button type="submit" class="bg-emerald-action hover:bg-emerald-hover text-white w-full py-3 px-6 rounded-full font-section text-label-md mt-2 shadow-sm transition-colors">
      Đăng nhập
    </button>
  </form>
</section>

<p class="text-center font-body text-body-md text-ink-secondary">
  <a href="/" class="text-emerald-action hover:underline">← Quay lại trang chủ</a>
</p>
