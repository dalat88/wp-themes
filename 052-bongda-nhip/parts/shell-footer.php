<?php
defined('ABSPATH') || exit;
?>
<footer class="bznh-tailend">
    <div class="bznh-tailend-inner">
        <?php echo bznh_shell_leagues(); ?>
        <div class="bznh-tailend-gridbox">
            <div class="bznh-tailend-sign"><?php echo bznh_logo('bznh-tailend-crestmark'); ?><p><?php echo esc_html(bznh_design('footer_about')); ?></p><?php echo bznh_shell_social(); ?></div>
            <?php echo bznh_shell_foot_cols(); ?>
        </div>
        <?php echo bznh_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo bznh_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'odds' => 'Kèo'));
