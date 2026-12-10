<?php
/**
 * @var string $title
 * @var string $appName
 */
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($title ?? 'GameCraft') ?> | <?= e($appName) ?></title>

<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'page-bg': '#F8FAFC',
        'on-page-bg': '#0F172A',
        'card-bg': '#FFFFFF',
        'on-card-bg': '#0F172A',
        'ink-primary': '#0F172A',
        'ink-secondary': '#475569',
        'line-soft': '#E2E8F0',
        'emerald-action': '#15803D',
        'on-emerald-action': '#FFFFFF',
        'emerald-hover': '#166534',
        'emerald-tint': '#DCFCE7',
        'emerald-ink': '#14532D',
        'danger-action': '#DC2626',
        'on-danger-action': '#FFFFFF',
        'danger-hover': '#B91C1C',
        'danger-tint': '#FEE2E2',
        'danger-ink': '#991B1B',
        'rare-tint': '#E0F2FE',
        'rare-ink': '#0369A1',
        'epic-tint': '#F3E8FF',
        'epic-ink': '#6D28D9',
        'legendary-tint': '#FEF3C7',
        'legendary-ink': '#B45309',
        'common-tint': '#F1F5F9',
        'common-ink': '#475569',
        'table-alt': '#F8FAFC',
      },
      borderRadius: {
        'md': '12px',
        'lg': '16px',
        'xl': '20px',
        '2xl': '24px',
        '3xl': '28px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '40px',
        'page-margin': '32px',
      },
      fontFamily: {
        // Font Minecraft (khai báo @font-face ở app.css) CHỈ dùng cho tiêu đề
        // và tên vật phẩm: hero/section/title. Toàn bộ phần còn lại — nội dung,
        // nhãn, ô nhập, thống kê, dropdown — dùng font thường (Inter).
        'sans': ['"Inter"', 'system-ui', 'sans-serif'],
        'hero': ['"Minecraft"', 'sans-serif'],
        'section': ['"Minecraft"', 'sans-serif'],
        'title': ['"Minecraft"', 'sans-serif'],
        'body': ['"Inter"', 'system-ui', 'sans-serif'],
        'label': ['"Inter"', 'system-ui', 'sans-serif'],
        'mono': ['"JetBrains Mono"', 'monospace'],
      },
      fontSize: {
        'hero': ['44px', { lineHeight: '60px', letterSpacing: '-0.01em', fontWeight: '700' }],
        'hero-mobile': ['32px', { lineHeight: '46px', letterSpacing: '-0.01em', fontWeight: '700' }],
        'section': ['24px', { lineHeight: '36px', letterSpacing: '-0.01em', fontWeight: '700' }],
        'card-title': ['18px', { lineHeight: '28px', letterSpacing: '0em', fontWeight: '700' }],
        'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0em', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0em', fontWeight: '400' }],
        'label-md': ['14px', { lineHeight: '20px', letterSpacing: '0em', fontWeight: '600' }],
        'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.01em', fontWeight: '600' }],
        'mono': ['13px', { lineHeight: '18px', letterSpacing: '0em', fontWeight: '500' }],
      },
      transitionDuration: {
        'state-change': '150ms',
        'press': '100ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'press': 'ease-out',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=JetBrains+Mono:wght@500;700&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
<style>.material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }</style>
<?php /* ?v=filemtime để trình duyệt lấy CSS mới mỗi khi file thay đổi (Apache không gửi Cache-Control). */ ?>
<link rel="stylesheet" href="/assets/css/app.css?v=<?= @filemtime(dirname(__DIR__, 2) . '/public/assets/css/app.css') ?: '1' ?>">
<link rel="icon" href="/assets/img/logo/logo1.png">
