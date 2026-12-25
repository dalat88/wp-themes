<?php
defined('ABSPATH') || exit;
?>
<footer class="gotv-ending">
    <div class="gotv-ending-within">
        <div class="gotv-ending-verticals"><?php echo gotv_shell_foot_cols(); ?></div>
        <div class="gotv-ending-sign"><?php echo gotv_logo('gotv-ending-symbol'); ?><p><?php echo esc_html(gotv_design('footer_about')); ?></p><?php echo gotv_shell_social(); ?></div>
        <?php echo gotv_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo gotv_shell_tabbar(array('live' => 'Tỷ số', 'lottery' => 'Xổ số', 'esports' => 'Esports', 'stream' => 'Trực tiếp'));
