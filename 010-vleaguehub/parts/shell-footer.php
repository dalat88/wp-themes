<?php
defined('ABSPATH') || exit;
?>
<footer class="s270-shutter">
    <div class="s270-holder s270-shutter-in">
        <div class="s270-shutter-cols"><?php echo s270_foot_columns(); ?></div>
        <div class="s270-shutter-poster">
            <strong><?php echo esc_html(S270_SITE['brand']); ?></strong>
            <p><?php echo esc_html(S270_SITE['about']); ?></p>
            <p>Dân phố tự lập, không phải trang của VPF, VFF hay đội bóng nào dự giải.</p>
        </div>
    </div>
    <div class="s270-pavement">
        <div class="s270-holder s270-pavement-in">
            <span>© <?php echo esc_html(s270_time('Y') . ' ' . S270_SITE['brand']); ?></span>
            <?php echo s270_nav('legal', 's270-pavement-law', 'Chính sách'); ?>
        </div>
    </div>
</footer>
