<?php
defined('ABSPATH') || exit;
?>
<footer class="s184-garden">
    <?php echo s184_clouds('s184-garden-cloud'); ?>
    <div class="s184-garden-in">
        <?php echo s184_brand(); ?>
        <p class="s184-garden-about"><?php echo esc_html(S184_SITE['about']); ?></p>
        <?php echo s184_foot_columns(); ?>
        <?php echo s184_nav('legal', 's184-lawful', 'Chính sách'); ?>
        <p class="s184-garden-note">© <?php echo esc_html(s184_time('Y') . ' ' . S184_SITE['brand']); ?>. Đây là trang tham khảo độc lập. Trang không do LPL, ban tổ chức, nhà phát hành hoặc đội tuyển nào lập ra hay bảo trợ.</p>
    </div>
</footer>
