<?php
defined('ABSPATH') || exit;
?>
<footer class="s155-sea">
    <div class="s155-holder">
        <p class="s155-sea-say"><?php echo esc_html(S155_SITE['about']); ?></p>
        <div class="s155-sea-links"><?php echo s155_foot_columns(); ?></div>
        <div class="s155-sea-end">
            <?php echo s155_brand(); ?>
            <p>Trang độc lập. Không có quan hệ với công ty xổ số kiến thiết của bất kỳ tỉnh miền Trung nào. © <?php echo esc_html(s155_time('Y')); ?></p>
            <?php echo s155_nav('legal', 's155-policy', 'Chính sách'); ?>
        </div>
    </div>
</footer>
