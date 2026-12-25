<?php
defined('ABSPATH') || exit;
?>
<footer class="bdvn-bottomline">
    <div class="bdvn-bottomline-inner">
        <?php echo bdvn_shell_leagues(); ?>
        <div class="bdvn-bottomline-lattice">
            <div class="bdvn-bottomline-maker"><?php echo bdvn_logo('bdvn-bottomline-logotype'); ?><p><?php echo esc_html(bdvn_design('footer_about')); ?></p><?php echo bdvn_shell_social(); ?></div>
            <?php echo bdvn_shell_foot_cols(); ?>
        </div>
        <?php echo bdvn_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo bdvn_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'odds' => 'Kèo'));
