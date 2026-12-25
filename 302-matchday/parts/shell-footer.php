<?php
defined('ABSPATH') || exit;
?>
<footer class="md-underside">
    <div class="md-underside-inbox">
        <div class="md-underside-layout">
            <div class="md-underside-maker"><?php echo md_logo('md-underside-logotype'); ?><p><?php echo esc_html(md_design('footer_about')); ?></p><?php echo md_shell_social(); ?></div>
            <?php echo md_shell_foot_cols(); ?>
        </div>
        <?php echo md_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo md_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'stream' => 'Trực tiếp', 'standings' => 'BXH'));
