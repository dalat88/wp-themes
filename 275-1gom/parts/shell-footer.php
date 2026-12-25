<?php
defined('ABSPATH') || exit;
?>
<footer class="gom-closing">
    <div class="gom-closing-inset">
        <div class="gom-closing-lanes"><?php echo gom_shell_foot_cols(); ?></div>
        <div class="gom-closing-identity"><?php echo gom_logo('gom-closing-trademark'); ?><p><?php echo esc_html(gom_design('footer_about')); ?></p><?php echo gom_shell_social(); ?></div>
        <?php echo gom_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo gom_shell_tabbar(array('live' => 'Tỷ số', 'lottery' => 'Xổ số', 'esports' => 'Esports', 'stream' => 'Trực tiếp'));
