<?php
defined('ABSPATH') || exit;
?>
<footer class="blu-bottomline">
    <div class="blu-bottomline-inner">
        <?php echo blu_shell_leagues(); ?>
        <div class="blu-bottomline-lattice">
            <div class="blu-bottomline-maker"><?php echo blu_logo('blu-bottomline-logotype'); ?><p><?php echo esc_html(blu_design('footer_about')); ?></p><?php echo blu_shell_social(); ?></div>
            <?php echo blu_shell_foot_cols(); ?>
        </div>
        <?php echo blu_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo blu_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'odds' => 'Kèo'));
