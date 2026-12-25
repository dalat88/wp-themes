<?php
defined('ABSPATH') || exit;
?>
<footer class="s113-tailend">
    <svg class="s113-hills" viewBox="0 0 1440 150" preserveAspectRatio="none" aria-hidden="true"><path class="s113-hill-far" d="M0 90C180 20 330 30 520 80s360 50 520-10 280-40 400 10v70H0z"/><path class="s113-hill-near" d="M0 120c200-60 420-40 640-5s430 20 560-20 180-25 240-5v60H0z"/></svg>
    <div class="s113-tailend-in">
        <p class="s113-tailend-say"><?php echo esc_html(S113_SITE['about']); ?></p>
        <div class="s113-tailend-cols"><?php echo s113_foot_columns(); ?></div>
        <?php echo s113_nav('legal', 's113-policy', 'Chính sách'); ?>
        <p class="s113-tailend-end">© <?php echo esc_html(s113_time('Y') . ' ' . S113_SITE['brand']); ?>. Đây là trang tra lịch độc lập. Chúng tôi không thuộc và không nói thay cho giải đấu hay đội bóng nào.</p>
    </div>
</footer>
