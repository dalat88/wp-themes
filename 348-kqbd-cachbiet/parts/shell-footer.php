<?php
defined('ABSPATH') || exit;
?>
<footer class="kzca-underside">
    <div class="kzca-underside-within">
        <?php echo kzca_shell_leagues(); ?>
        <div class="kzca-underside-lattice">
            <div class="kzca-underside-house"><?php echo kzca_logo('kzca-underside-emblem'); ?><p><?php echo esc_html(kzca_design('footer_about')); ?></p><?php echo kzca_shell_social(); ?></div>
            <?php echo kzca_shell_foot_cols(); ?>
        </div>
        <?php echo kzca_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo kzca_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'results' => 'Kết quả'));
