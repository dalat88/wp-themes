<?php
defined('ABSPATH') || exit;
?>
<footer class="bzke-tailend">
    <div class="bzke-tailend-inset">
        <?php echo bzke_shell_leagues(); ?>
        <div class="bzke-tailend-lattice">
            <div class="bzke-tailend-identity"><?php echo bzke_logo('bzke-tailend-symbol'); ?><p><?php echo esc_html(bzke_design('footer_about')); ?></p><?php echo bzke_shell_social(); ?></div>
            <?php echo bzke_shell_foot_cols(); ?>
        </div>
        <?php echo bzke_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo bzke_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'odds' => 'Kèo'));
