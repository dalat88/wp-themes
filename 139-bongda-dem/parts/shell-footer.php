<?php
defined('ABSPATH') || exit;
?>
<footer class="bzde-plinth">
    <div class="bzde-plinth-inset">
        <?php echo bzde_shell_leagues(); ?>
        <div class="bzde-plinth-lattice">
            <div class="bzde-plinth-sign"><?php echo bzde_logo('bzde-plinth-crestmark'); ?><p><?php echo esc_html(bzde_design('footer_about')); ?></p><?php echo bzde_shell_social(); ?></div>
            <?php echo bzde_shell_foot_cols(); ?>
        </div>
        <?php echo bzde_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo bzde_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'odds' => 'Kèo'));
