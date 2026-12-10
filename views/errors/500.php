<?php
/**
 * Trang 500 — lỗi hệ thống khi xử lý yêu cầu.
 *
 * Mỗi lần lỗi được cấp một mã tham chiếu và ghi kèm vào error_log, nên người
 * dùng có thể báo lại mã này để đối chiếu log. Ở chế độ gỡ lỗi (APP_DEBUG),
 * chi tiết ngoại lệ được hiện trong khối thu gọn; ở production thì không lộ
 * thông tin nội bộ.
 *
 * @var string $appName
 * @var string $reference
 * @var string|null $debugDetail
 */
$reference   = $reference ?? '';
$debugDetail = $debugDetail ?? null;
?>
<div class="w-full max-w-lg flex flex-col gap-4">
  <div class="bg-card-bg border border-line-soft rounded-3xl shadow-lg p-8 md:p-10 flex flex-col items-center text-center gap-6">

    <a href="/" class="flex items-center gap-2.5" aria-label="<?= e($appName) ?> — Trang chủ">
      <?php $size = 'w-10 h-10'; $class = 'drop-shadow-sm'; require __DIR__ . '/../partials/logo.php'; ?>
      <span class="font-section text-section text-ink-primary"><?= e($appName) ?></span>
    </a>

    <div class="flex flex-col items-center gap-2">
      <span class="w-16 h-16 rounded-2xl bg-danger-tint text-danger-ink flex items-center justify-center">
        <span class="material-symbols-outlined text-[32px]" aria-hidden="true">error</span>
      </span>
      <p class="font-hero text-[56px] leading-none text-danger-ink [text-shadow:3px_3px_0_#FEE2E2] mt-1">500</p>
      <h1 class="font-section text-section text-ink-primary">Đã xảy ra lỗi</h1>
      <p class="font-body text-body-md text-ink-secondary text-balance">
        Hệ thống gặp sự cố khi xử lý yêu cầu. Vui lòng thử lại sau ít phút — nếu lỗi vẫn tiếp diễn, hãy báo lại mã tham chiếu bên dưới.
      </p>
    </div>

    <?php if ($reference !== ''): ?>
      <p class="font-body text-label-sm text-ink-secondary">
        Mã tham chiếu:
        <span class="font-mono text-mono text-ink-primary bg-common-tint border border-line-soft rounded-full px-2.5 py-0.5"><?= e($reference) ?></span>
      </p>
    <?php endif; ?>

    <div class="flex flex-wrap items-center justify-center gap-2.5">
      <button type="button" onclick="location.reload()"
              class="bg-emerald-action hover:bg-emerald-hover text-white px-6 py-2.5 rounded-full font-section text-label-md shadow-sm transition-colors inline-flex items-center gap-2">
        <span class="material-symbols-outlined text-card-title" aria-hidden="true">refresh</span>
        <span>Thử lại</span>
      </button>
      <a href="/" class="bg-card-bg border border-line-soft hover:border-emerald-action hover:bg-emerald-tint/40 text-ink-primary px-6 py-2.5 rounded-full font-section text-label-md shadow-sm transition-colors">
        Về trang chủ
      </a>
    </div>
  </div>

  <?php if (is_string($debugDetail) && $debugDetail !== ''): ?>
    <details class="bg-ink-primary text-white rounded-2xl shadow-lg overflow-hidden">
      <summary class="cursor-pointer px-5 py-3.5 font-section text-label-md select-none hover:bg-white/5 transition-colors">
        Chi tiết lỗi (chỉ hiện khi APP_DEBUG=true)
      </summary>
      <pre class="px-5 pb-4 pt-1 m-0 max-h-80 overflow-auto font-mono text-[12px] leading-relaxed whitespace-pre-wrap break-words"><?= e($debugDetail) ?></pre>
    </details>
  <?php endif; ?>
</div>
