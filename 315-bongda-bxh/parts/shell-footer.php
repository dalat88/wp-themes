<?php
defined('ABSPATH') || exit;
?>
<footer class="bdbh-ground">
    <div class="bdbh-ground-inward">
        <?php echo bdbh_shell_leagues(); ?>
        <div class="bdbh-ground-layout">
            <div class="bdbh-ground-maker"><?php echo bdbh_logo('bdbh-ground-logotype'); ?><p><?php echo esc_html(bdbh_design('footer_about')); ?></p><?php echo bdbh_shell_social(); ?></div>
            <?php echo bdbh_shell_foot_cols(); ?>
        </div>
        <?php echo bdbh_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo bdbh_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'odds' => 'Kèo'));
