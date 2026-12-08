<?php
/**
 * Logo GameCraft dùng chung cho header / sidebar / footer / đăng nhập / 404.
 *
 * Ảnh public/assets/img/logo/logo.png (728×596, nền trong suốt). Phần trong
 * suốt hai bên chiếm khá nhiều nên nếu ép vào ô vuông bằng object-contain thì
 * khối cỏ hiện ra bé. Ở đây khung giữ đúng kích thước $size, còn ảnh cao bằng
 * khung và tràn nhẹ sang hai bên (phần tràn là nền trong suốt, không thấy được)
 * để khối cỏ chiếm gần hết khung như logo cũ.
 *
 * @var string $size  lớp Tailwind cho khung, mặc định w-12 h-12
 * @var string $class lớp bổ sung cho khung, vd drop-shadow-md
 */
$size  = $size ?? 'w-12 h-12';
$class = $class ?? '';
?>
<span class="<?= e($size) ?> <?= e($class) ?> flex items-center justify-center shrink-0" aria-hidden="true">
  <img src="/assets/img/logo/logo1.png"
       alt=""
       width="728"
       height="596"
       class="h-full w-auto max-w-none">
</span>
