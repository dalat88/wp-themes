<?php
defined('ABSPATH') || exit;
?>
<footer class="bzqg-ending">
    <div class="bzqg-ending-inner">
        <?php echo bzqg_shell_leagues(); ?>
        <div class="bzqg-ending-lattice">
            <div class="bzqg-ending-emblem"><?php echo bzqg_logo('bzqg-ending-trademark'); ?><p><?php echo esc_html(bzqg_design('footer_about')); ?></p><?php echo bzqg_shell_social(); ?></div>
            <?php echo bzqg_shell_foot_cols(); ?>
        </div>
        <?php echo bzqg_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo bzqg_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'odds' => 'Kèo'));
