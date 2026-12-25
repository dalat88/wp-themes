<?php
defined('ABSPATH') || exit;
?>
<footer class="utmw-bottomline">
    <div class="utmw-bottomline-inbox">
        <div class="utmw-bottomline-identity"><?php echo utmw_logo('utmw-bottomline-badge'); ?><p><?php echo esc_html(utmw_design('footer_about')); ?></p><nav class="utmw-bottomline-anchors" aria-label="Liên kết nhanh"><?php echo utmw_menu_links('top'); ?></nav></div>
        <div class="utmw-bottomline-colset"><?php echo utmw_shell_foot_cols(); ?></div>
        <?php echo utmw_shell_social() . utmw_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo utmw_shell_tabbar(array('home' => 'Trang chủ', 'compare' => 'Nguồn giá', 'odds' => 'Tỷ lệ', 'live' => 'Tỷ số'));
