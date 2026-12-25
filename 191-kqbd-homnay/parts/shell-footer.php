<?php
defined('ABSPATH') || exit;
?>
<footer class="kzhn-sole">
    <div class="kzhn-sole-inner">
        <?php echo kzhn_shell_leagues(); ?>
        <div class="kzhn-sole-mosaic">
            <div class="kzhn-sole-identity"><?php echo kzhn_logo('kzhn-sole-emblem'); ?><p><?php echo esc_html(kzhn_design('footer_about')); ?></p><?php echo kzhn_shell_social(); ?></div>
            <?php echo kzhn_shell_foot_cols(); ?>
        </div>
        <?php echo kzhn_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo kzhn_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'results' => 'Kết quả'));
