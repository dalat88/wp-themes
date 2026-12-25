<?php
defined('ABSPATH') || exit;
?>
<footer class="kzlu-base">
    <div class="kzlu-base-inset">
        <?php echo kzlu_shell_leagues(); ?>
        <div class="kzlu-base-mosaic">
            <div class="kzlu-base-identity"><?php echo kzlu_logo('kzlu-base-trademark'); ?><p><?php echo esc_html(kzlu_design('footer_about')); ?></p><?php echo kzlu_shell_social(); ?></div>
            <?php echo kzlu_shell_foot_cols(); ?>
        </div>
        <?php echo kzlu_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo kzlu_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'results' => 'Kết quả'));
