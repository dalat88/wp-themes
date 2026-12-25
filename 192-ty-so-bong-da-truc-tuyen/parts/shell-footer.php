<?php
defined('ABSPATH') || exit;
?>
<footer class="s102-end">
    <div class="s102-sleepers" aria-hidden="true"></div>
    <div class="s102-envelope">
        <div class="s102-end-lines"><?php echo s102_foot_columns(); ?></div>
        <div class="s102-end-sign">
            <?php echo s102_brand(); ?>
            <p><?php echo esc_html(S102_SITE['about']); ?></p>
            <p>Tỷ Số Xanh là trang độc lập. Trang không do giải đấu, câu lạc bộ hay liên đoàn nào lập ra hoặc bảo trợ.</p>
        </div>
        <div class="s102-end-law">
            <span>© <?php echo esc_html(s102_time('Y') . ' ' . S102_SITE['brand']); ?></span>
            <?php echo s102_nav('legal', 's102-law', 'Chính sách'); ?>
        </div>
    </div>
</footer>
