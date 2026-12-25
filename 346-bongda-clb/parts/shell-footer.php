<?php
defined('ABSPATH') || exit;
?>
<footer class="bzcl-ending">
    <div class="bzcl-ending-inset">
        <?php echo bzcl_shell_leagues(); ?>
        <div class="bzcl-ending-gridbox">
            <div class="bzcl-ending-sign"><?php echo bzcl_logo('bzcl-ending-crestmark'); ?><p><?php echo esc_html(bzcl_design('footer_about')); ?></p><?php echo bzcl_shell_social(); ?></div>
            <?php echo bzcl_shell_foot_cols(); ?>
        </div>
        <?php echo bzcl_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo bzcl_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'odds' => 'Kèo'));
