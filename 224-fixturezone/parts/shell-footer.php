<?php
defined('ABSPATH') || exit;
?>
<footer class="s220-dockyard">
    <div class="s220-holder s220-yard">
        <div class="s220-yard-slip">
            <p class="s220-yard-name"><?php echo esc_html(S220_SITE['brand']); ?></p>
            <p><?php echo esc_html(S220_SITE['about']); ?></p>
            <p>Bảng do một nhóm độc lập vận hành, không đại diện cho giải, đội bóng hay nhà cái.</p>
        </div>
        <?php echo s220_foot_columns(); ?>
    </div>
    <div class="s220-holder s220-yard-end">
        <span>© <?php echo esc_html(s220_time('Y') . ' ' . S220_SITE['brand']); ?></span>
        <?php echo s220_nav('legal', 's220-lawbox', 'Chính sách'); ?>
    </div>
</footer>
