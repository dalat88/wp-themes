<?php
defined('ABSPATH') || exit;
?>
<footer class="gosc-sole">
    <div class="gosc-sole-inbox">
        <div class="gosc-sole-verticals"><?php echo gosc_shell_foot_cols(); ?></div>
        <div class="gosc-sole-identity"><?php echo gosc_logo('gosc-sole-logotype'); ?><p><?php echo esc_html(gosc_design('footer_about')); ?></p><?php echo gosc_shell_social(); ?></div>
        <?php echo gosc_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo gosc_shell_tabbar(array('live' => 'Tỷ số', 'lottery' => 'Xổ số', 'esports' => 'Esports', 'stream' => 'Trực tiếp'));
