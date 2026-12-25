<?php
defined('ABSPATH') || exit;
?>
<footer class="s223-end">
    <div class="s223-end-cells">
        <div class="s223-end-say">
            <h2 class="s223-bottomline-title"><?php echo esc_html(S223_SITE['brand']); ?></h2>
            <p><?php echo esc_html(S223_SITE['about']); ?></p>
            <p>Bảng tính độc lập, không liên quan tới giải đấu, câu lạc bộ hay nhà cái nào.</p>
        </div>
        <?php echo s223_foot_columns(); ?>
    </div>
    <div class="s223-end-bar">
        <p>Sẵn sàng · © <?php echo esc_html(s223_time('Y')); ?></p>
        <?php echo s223_nav('legal', 's223-policy', 'Chính sách'); ?>
    </div>
</footer>
