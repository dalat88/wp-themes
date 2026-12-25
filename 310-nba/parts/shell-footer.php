<?php
defined('ABSPATH') || exit;
?>
<footer class="s172-floor">
    <div class="s172-shellbox">
        <p class="s172-floor-name" aria-hidden="true"><?php echo esc_html(S172_SITE['brand']); ?></p>
        <div class="s172-floor-row">
            <p class="s172-floor-about"><?php echo esc_html(S172_SITE['about']); ?></p>
            <?php echo s172_foot_columns(); ?>
        </div>
        <div class="s172-floor-end">
            <?php echo s172_nav('legal', 's172-floor-legal', 'Chính sách'); ?>
            <p>© <?php echo esc_html(s172_time('Y') . ' ' . S172_SITE['brand']); ?>. Đây không phải trang của NBA. Hiệp Bốn hoạt động độc lập với giải, các đội và nhà thi đấu.</p>
        </div>
    </div>
</footer>
