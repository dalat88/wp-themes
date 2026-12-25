<?php
defined('ABSPATH') || exit;
?>
<footer class="utlv-tailend">
    <div class="utlv-tailend-within">
        <div class="utlv-tailend-identity"><?php echo utlv_logo('utlv-tailend-badge'); ?><p><?php echo esc_html(utlv_design('footer_about')); ?></p><nav class="utlv-tailend-shortcuts" aria-label="Liên kết nhanh"><?php echo utlv_menu_links('top'); ?></nav></div>
        <div class="utlv-tailend-colset"><?php echo utlv_shell_foot_cols(); ?></div>
        <?php echo utlv_shell_social() . utlv_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo utlv_shell_tabbar(array('home' => 'Trang chủ', 'compare' => 'Nguồn giá', 'odds' => 'Tỷ lệ', 'live' => 'Tỷ số'));
