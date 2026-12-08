<?php
/**
 * Thẻ vật phẩm dùng chung: trang chủ, danh sách, chi tiết và "Vật phẩm liên quan".
 *
 * @var array $item
 *
 * Ảnh vật phẩm (1024×1024, nền trong suốt) phải luôn hiện trọn vẹn.
 *
 * Trước đây <article> bị ép aspect-square nên ô ảnh chỉ còn một dải ngang
 * thấp (194×96 ở desktop, 137×23 ở mobile) và ảnh dùng object-cover: ảnh
 * vuông bị cắt cụt hai bên, có vật phẩm chỉ thấy đúng một lát giữa (ngọn
 * đuốc, cây cung...). Giờ chiều cao thẻ theo nội dung, còn ô ảnh giữ
 * aspect-square (luôn vuông ở mọi bề rộng) và ảnh dùng object-contain nên
 * thấy đủ hình, không bị kéo giãn hay cắt.
 *
 * Thẻ được thu gọn so với bản đầu: lưới 5 cột ở desktop (thay vì 4), padding
 * trong thẻ nhỏ lại, ô ảnh có thêm đệm nên hình vật phẩm chiếm khoảng 80%
 * khung thay vì phủ kín, tiêu đề dùng cỡ chữ nhỏ hơn.
 */
?>
<article class="bg-card-bg border border-line-soft hover:border-emerald-action rounded-2xl p-3 shadow-sm hover:shadow-md transition-all flex flex-col justify-between gap-2.5">
  <a href="/items/<?= (int) $item['ma_vp'] ?>" class="w-full sm:w-4/5 mx-auto aspect-square rounded-xl overflow-hidden border border-line-soft bg-[#ebebeb] p-2 block shrink-0">
    <img src="<?= e($item['image_url']) ?>" alt="<?= e($item['ten_vp']) ?>" loading="lazy" class="w-full h-full object-contain">
  </a>
  <div class="flex flex-col gap-0.5">
    <h3 class="font-section text-body-lg font-bold text-ink-primary leading-snug">
      <a href="/items/<?= (int) $item['ma_vp'] ?>" class="hover:text-emerald-action transition-colors"><?= e($item['ten_vp']) ?></a>
    </h3>
    <p class="font-body text-label-md text-ink-secondary"><?= e($item['category_label']) ?></p>
  </div>
  <div class="flex flex-col items-start gap-1 pt-0.5 sm:flex-row sm:items-center sm:justify-between sm:gap-2">
    <span class="inline-flex items-center gap-1.5 bg-<?= e($item['rarity_class']) ?>-tint text-<?= e($item['rarity_class']) ?>-ink px-2 py-0.5 rounded-full font-label text-label-sm whitespace-nowrap">
      <span class="w-1.5 h-1.5 rounded-full bg-<?= e($item['rarity_class']) ?>-ink inline-block" aria-hidden="true"></span>
      <?= e($item['rarity_label']) ?>
    </span>
    <a href="/items/<?= (int) $item['ma_vp'] ?>" class="font-label text-label-sm text-emerald-action hover:text-emerald-hover transition-colors whitespace-nowrap">
      Xem chi tiết
    </a>
  </div>
</article>
