<?php
defined('ABSPATH') || exit;
?>
<footer class="gocu-basement">
    <div class="gocu-basement-inner">
        <div class="gocu-basement-lanes"><?php echo gocu_shell_foot_cols(); ?></div>
        <div class="gocu-basement-house"><?php echo gocu_logo('gocu-basement-trademark'); ?><p><?php echo esc_html(gocu_design('footer_about')); ?></p><?php echo gocu_shell_social(); ?></div>
        <?php echo gocu_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo gocu_shell_tabbar(array('live' => 'Tỷ số', 'lottery' => 'Xổ số', 'esports' => 'Esports', 'stream' => 'Trực tiếp'));
