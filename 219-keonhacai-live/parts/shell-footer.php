<?php
defined('ABSPATH') || exit;
?>
<footer class="knl-underside">
    <div class="knl-underside-inner">
        <div class="knl-underside-lanes"><?php echo knl_shell_foot_cols(true); ?></div>
        <div class="knl-underside-identity"><?php echo knl_logo('knl-underside-logotype'); ?><p><?php echo esc_html(knl_design('footer_about')); ?></p><?php echo knl_shell_social(); ?></div>
        <?php echo knl_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo knl_shell_tabbar(array('inplay' => 'Kèo live', 'odds' => 'Hôm nay', 'moves' => 'Kèo chạy', 'stream' => 'Xem'));
