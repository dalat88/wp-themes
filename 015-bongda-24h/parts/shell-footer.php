<?php
defined('ABSPATH') || exit;
?>
<footer class="bdhh-ground">
    <div class="bdhh-ground-within">
        <?php echo bdhh_shell_leagues(); ?>
        <div class="bdhh-ground-gridbox">
            <div class="bdhh-ground-identity"><?php echo bdhh_logo('bdhh-ground-logotype'); ?><p><?php echo esc_html(bdhh_design('footer_about')); ?></p><?php echo bdhh_shell_social(); ?></div>
            <?php echo bdhh_shell_foot_cols(); ?>
        </div>
        <?php echo bdhh_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo bdhh_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'odds' => 'Kèo'));
