<?php
defined('ABSPATH') || exit;
?>
<footer class="kzhi-floor">
    <div class="kzhi-floor-inset">
        <?php echo kzhi_shell_leagues(); ?>
        <div class="kzhi-floor-mosaic">
            <div class="kzhi-floor-maker"><?php echo kzhi_logo('kzhi-floor-symbol'); ?><p><?php echo esc_html(kzhi_design('footer_about')); ?></p><?php echo kzhi_shell_social(); ?></div>
            <?php echo kzhi_shell_foot_cols(); ?>
        </div>
        <?php echo kzhi_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo kzhi_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'results' => 'Kết quả'));
