<?php
defined('ABSPATH') || exit;
?>
<footer class="kzna-bottomline">
    <div class="kzna-bottomline-inbox">
        <?php echo kzna_shell_leagues(); ?>
        <div class="kzna-bottomline-lattice">
            <div class="kzna-bottomline-identity"><?php echo kzna_logo('kzna-bottomline-logotype'); ?><p><?php echo esc_html(kzna_design('footer_about')); ?></p><?php echo kzna_shell_social(); ?></div>
            <?php echo kzna_shell_foot_cols(); ?>
        </div>
        <?php echo kzna_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo kzna_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'results' => 'Kết quả'));
