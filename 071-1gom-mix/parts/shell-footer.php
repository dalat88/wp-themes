<?php
defined('ABSPATH') || exit;
?>
<footer class="gomx-sole">
    <div class="gomx-sole-inset">
        <div class="gomx-sole-colset"><?php echo gomx_shell_foot_cols(); ?></div>
        <div class="gomx-sole-identity"><?php echo gomx_logo('gomx-sole-trademark'); ?><p><?php echo esc_html(gomx_design('footer_about')); ?></p><?php echo gomx_shell_social(); ?></div>
        <?php echo gomx_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo gomx_shell_tabbar(array('live' => 'Tỷ số', 'lottery' => 'Xổ số', 'esports' => 'Esports', 'stream' => 'Trực tiếp'));
