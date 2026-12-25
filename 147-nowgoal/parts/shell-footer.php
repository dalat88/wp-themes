<?php
defined('ABSPATH') || exit;
?>
<footer class="nwg-tailend">
    <div class="nwg-tailend-inward">
        <div class="nwg-tailend-layout">
            <div class="nwg-tailend-identity"><?php echo nwg_logo('nwg-tailend-logotype'); ?><p><?php echo esc_html(nwg_design('footer_about')); ?></p><?php echo nwg_shell_social(); ?></div>
            <div class="nwg-tailend-stacks"><?php echo nwg_shell_foot_cols(); ?></div>
        </div>
        <?php echo nwg_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo nwg_shell_tabbar(array('home' => 'Bảng', 'live' => 'Tỷ số', 'odds' => 'Tỷ lệ', 'fixtures' => 'Lịch'));
