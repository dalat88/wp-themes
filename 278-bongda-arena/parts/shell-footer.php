<?php
defined('ABSPATH') || exit;
?>
<footer class="bzar-floor">
    <div class="bzar-floor-inbox">
        <?php echo bzar_shell_leagues(); ?>
        <div class="bzar-floor-mesh">
            <div class="bzar-floor-identity"><?php echo bzar_logo('bzar-floor-logotype'); ?><p><?php echo esc_html(bzar_design('footer_about')); ?></p><?php echo bzar_shell_social(); ?></div>
            <?php echo bzar_shell_foot_cols(); ?>
        </div>
        <?php echo bzar_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo bzar_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'odds' => 'Kèo'));
