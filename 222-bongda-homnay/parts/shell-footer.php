<?php
defined('ABSPATH') || exit;
?>
<footer class="bdhn-basement">
    <div class="bdhn-basement-inset">
        <?php echo bdhn_shell_leagues(); ?>
        <div class="bdhn-basement-matrix">
            <div class="bdhn-basement-sign"><?php echo bdhn_logo('bdhn-basement-crestmark'); ?><p><?php echo esc_html(bdhn_design('footer_about')); ?></p><?php echo bdhn_shell_social(); ?></div>
            <?php echo bdhn_shell_foot_cols(); ?>
        </div>
        <?php echo bdhn_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo bdhn_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'odds' => 'Kèo'));
