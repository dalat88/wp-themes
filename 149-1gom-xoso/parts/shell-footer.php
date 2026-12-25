<?php
defined('ABSPATH') || exit;
?>
<footer class="goxs-closing">
    <div class="goxs-closing-inward">
        <div class="goxs-closing-verticals"><?php echo goxs_shell_foot_cols(); ?></div>
        <div class="goxs-closing-emblem"><?php echo goxs_logo('goxs-closing-symbol'); ?><p><?php echo esc_html(goxs_design('footer_about')); ?></p><?php echo goxs_shell_social(); ?></div>
        <?php echo goxs_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo goxs_shell_tabbar(array('live' => 'Tỷ số', 'lottery' => 'Xổ số', 'esports' => 'Esports', 'stream' => 'Trực tiếp'));
