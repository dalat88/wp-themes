<?php
defined('ABSPATH') || exit;
?>
<footer class="utng-tailend">
    <div class="utng-tailend-inward">
        <div class="utng-tailend-identity"><?php echo utng_logo('utng-tailend-trademark'); ?><p><?php echo esc_html(utng_design('footer_about')); ?></p><nav class="utng-tailend-anchors" aria-label="Liên kết nhanh"><?php echo utng_menu_links('top'); ?></nav></div>
        <div class="utng-tailend-colset"><?php echo utng_shell_foot_cols(); ?></div>
        <?php echo utng_shell_social() . utng_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo utng_shell_tabbar(array('home' => 'Trang chủ', 'compare' => 'Nguồn giá', 'odds' => 'Tỷ lệ', 'live' => 'Tỷ số'));
