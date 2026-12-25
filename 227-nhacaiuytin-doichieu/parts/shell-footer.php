<?php
defined('ABSPATH') || exit;
?>
<footer class="utdc-base">
    <div class="utdc-base-inner">
        <div class="utdc-base-emblem"><?php echo utdc_logo('utdc-base-symbol'); ?><p><?php echo esc_html(utdc_design('footer_about')); ?></p><nav class="utdc-base-refs" aria-label="Liên kết nhanh"><?php echo utdc_menu_links('top'); ?></nav></div>
        <div class="utdc-base-colset"><?php echo utdc_shell_foot_cols(); ?></div>
        <?php echo utdc_shell_social() . utdc_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo utdc_shell_tabbar(array('home' => 'Trang chủ', 'compare' => 'Nguồn giá', 'odds' => 'Tỷ lệ', 'live' => 'Tỷ số'));
