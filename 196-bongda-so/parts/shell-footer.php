<?php
defined('ABSPATH') || exit;
?>
<footer class="bdso-base">
    <div class="bdso-base-inner">
        <?php echo bdso_shell_leagues(); ?>
        <div class="bdso-base-lattice">
            <div class="bdso-base-maker"><?php echo bdso_logo('bdso-base-logotype'); ?><p><?php echo esc_html(bdso_design('footer_about')); ?></p><?php echo bdso_shell_social(); ?></div>
            <?php echo bdso_shell_foot_cols(); ?>
        </div>
        <?php echo bdso_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo bdso_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'odds' => 'Kèo'));
