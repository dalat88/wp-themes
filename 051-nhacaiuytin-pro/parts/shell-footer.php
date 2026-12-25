<?php
defined('ABSPATH') || exit;
?>
<footer class="ncp-ground">
    <div class="ncp-ground-inward">
        <div class="ncp-ground-lanes"><div class="ncp-ground-emblem"><h2><?php echo esc_html(ncp_brand()); ?></h2><p><?php echo esc_html(ncp_design('footer_about')); ?></p><?php echo ncp_shell_social(); ?></div><?php echo ncp_shell_foot_cols(); ?></div>
        <?php echo ncp_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo ncp_shell_tabbar(array('home' => 'Số liệu', 'compare' => 'So giá', 'odds' => 'Tỷ lệ', 'moves' => 'Biến động'));
