<?php
defined('ABSPATH') || exit;
?>
<footer class="bdlv-closing">
    <div class="bdlv-closing-inner">
        <?php echo bdlv_shell_leagues(); ?>
        <div class="bdlv-closing-matrix">
            <div class="bdlv-closing-emblem"><?php echo bdlv_logo('bdlv-closing-trademark'); ?><p><?php echo esc_html(bdlv_design('footer_about')); ?></p><?php echo bdlv_shell_social(); ?></div>
            <?php echo bdlv_shell_foot_cols(); ?>
        </div>
        <?php echo bdlv_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo bdlv_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'odds' => 'Kèo'));
