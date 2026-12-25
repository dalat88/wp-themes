<?php
defined('ABSPATH') || exit;
?>
<footer class="kzsa-closing">
    <div class="kzsa-closing-inward">
        <?php echo kzsa_shell_leagues(); ?>
        <div class="kzsa-closing-lattice">
            <div class="kzsa-closing-house"><?php echo kzsa_logo('kzsa-closing-symbol'); ?><p><?php echo esc_html(kzsa_design('footer_about')); ?></p><?php echo kzsa_shell_social(); ?></div>
            <?php echo kzsa_shell_foot_cols(); ?>
        </div>
        <?php echo kzsa_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo kzsa_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'results' => 'Kết quả'));
