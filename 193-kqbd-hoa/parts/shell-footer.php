<?php
defined('ABSPATH') || exit;
?>
<footer class="kzho-plinth">
    <div class="kzho-plinth-inward">
        <?php echo kzho_shell_leagues(); ?>
        <div class="kzho-plinth-mosaic">
            <div class="kzho-plinth-identity"><?php echo kzho_logo('kzho-plinth-logotype'); ?><p><?php echo esc_html(kzho_design('footer_about')); ?></p><?php echo kzho_shell_social(); ?></div>
            <?php echo kzho_shell_foot_cols(); ?>
        </div>
        <?php echo kzho_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo kzho_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'results' => 'Kết quả'));
