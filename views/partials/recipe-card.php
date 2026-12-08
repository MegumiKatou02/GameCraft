<?php
/**
 * Thẻ công thức dùng cho danh sách công thức (công khai).
 *
 * Cùng khuôn với partials/item-card.php để hai danh sách trông như một hệ
 * thống: ô ảnh vuông dùng object-contain (không cắt sprite), tiêu đề + loại,
 * rồi hàng huy hiệu độ hiếm. Thẻ chỉ mang thông tin nhận diện — số lượng tạo,
 * số nguyên liệu và link hành động nằm ở trang chi tiết công thức.
 *
 * @var array $recipe
 */
$recipeId = (int) $recipe['ma_ct'];
?>
<article class="bg-card-bg border border-line-soft hover:border-emerald-action rounded-2xl p-3 shadow-sm hover:shadow-md transition-all flex flex-col justify-between gap-2.5">
  <a href="/recipes/<?= $recipeId ?>" class="w-full sm:w-4/5 mx-auto aspect-square rounded-xl overflow-hidden border border-line-soft bg-[#ebebeb] p-2 block shrink-0">
    <img src="<?= e($recipe['image_url']) ?>" alt="<?= e($recipe['ten_vp']) ?>" loading="lazy" class="w-full h-full object-contain">
  </a>

  <div class="flex flex-col gap-0.5">
    <h3 class="font-section text-body-lg font-bold text-ink-primary leading-snug">
      <a href="/recipes/<?= $recipeId ?>" class="hover:text-emerald-action transition-colors"><?= e($recipe['ten_vp']) ?></a>
    </h3>
    <p class="font-body text-label-md text-ink-secondary"><?= e($recipe['category_label']) ?></p>
  </div>

  <div class="flex flex-col items-start gap-1 pt-0.5">
    <span class="inline-flex items-center gap-1.5 bg-<?= e($recipe['rarity_class']) ?>-tint text-<?= e($recipe['rarity_class']) ?>-ink px-2 py-0.5 rounded-full font-label text-label-sm whitespace-nowrap">
      <span class="w-1.5 h-1.5 rounded-full bg-<?= e($recipe['rarity_class']) ?>-ink inline-block" aria-hidden="true"></span>
      <?= e($recipe['rarity_label']) ?>
    </span>
  </div>
</article>
