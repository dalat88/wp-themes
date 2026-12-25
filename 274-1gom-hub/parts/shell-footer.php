<?php
defined('ABSPATH') || exit;
?>
<footer class="gohu-base">
    <div class="gohu-base-inlay">
        <div class="gohu-base-columns"><?php echo gohu_shell_foot_cols(); ?></div>
        <div class="gohu-base-maker"><?php echo gohu_logo('gohu-base-trademark'); ?><p><?php echo esc_html(gohu_design('footer_about')); ?></p><?php echo gohu_shell_social(); ?></div>
        <?php echo gohu_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo gohu_shell_tabbar(array('live' => 'Tỷ số', 'lottery' => 'Xổ số', 'esports' => 'Esports', 'stream' => 'Trực tiếp'));
