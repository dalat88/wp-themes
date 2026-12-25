<?php
defined('ABSPATH') || exit;
?>
<footer class="bzvo-ending">
    <div class="bzvo-ending-inward">
        <?php echo bzvo_shell_leagues(); ?>
        <div class="bzvo-ending-lattice">
            <div class="bzvo-ending-emblem"><?php echo bzvo_logo('bzvo-ending-logotype'); ?><p><?php echo esc_html(bzvo_design('footer_about')); ?></p><?php echo bzvo_shell_social(); ?></div>
            <?php echo bzvo_shell_foot_cols(); ?>
        </div>
        <?php echo bzvo_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo bzvo_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'odds' => 'Kèo'));
