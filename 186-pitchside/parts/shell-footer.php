<?php
defined('ABSPATH') || exit;
?>
<footer class="ps-closing">
    <div class="ps-closing-inward">
        <div class="ps-closing-belt">
            <?php echo ps_logo('ps-closing-symbol'); ?>
            <nav class="ps-closing-quick" aria-label="Liên kết nhanh"><?php echo ps_menu_links('top'); ?></nav>
            <?php echo ps_shell_social(); ?>
        </div>
        <div class="ps-closing-mosaic"><?php echo ps_shell_foot_cols(); ?></div>
        <p class="ps-closing-about"><?php echo esc_html(ps_design('footer_about')); ?></p>
        <?php echo ps_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo ps_shell_tabbar(array('live' => 'Tỷ số', 'stream' => 'Trực tiếp', 'results' => 'Kết quả', 'odds' => 'Kèo'));
