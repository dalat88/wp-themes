<?php
defined('ABSPATH') || exit;
?>
<footer class="goli-closing">
    <div class="goli-closing-inner">
        <div class="goli-closing-stacks"><?php echo goli_shell_foot_cols(); ?></div>
        <div class="goli-closing-house"><?php echo goli_logo('goli-closing-logotype'); ?><p><?php echo esc_html(goli_design('footer_about')); ?></p><?php echo goli_shell_social(); ?></div>
        <?php echo goli_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo goli_shell_tabbar(array('live' => 'Tỷ số', 'lottery' => 'Xổ số', 'esports' => 'Esports', 'stream' => 'Trực tiếp'));
