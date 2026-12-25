<?php
defined('ABSPATH') || exit;
?>
<footer class="kzng-bottomline">
    <div class="kzng-bottomline-inset">
        <?php echo kzng_shell_leagues(); ?>
        <div class="kzng-bottomline-mesh">
            <div class="kzng-bottomline-house"><?php echo kzng_logo('kzng-bottomline-trademark'); ?><p><?php echo esc_html(kzng_design('footer_about')); ?></p><?php echo kzng_shell_social(); ?></div>
            <?php echo kzng_shell_foot_cols(); ?>
        </div>
        <?php echo kzng_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo kzng_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'results' => 'Kết quả'));
