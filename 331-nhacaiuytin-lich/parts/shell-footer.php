<?php
defined('ABSPATH') || exit;
?>
<footer class="utli-plinth">
    <div class="utli-plinth-inbox">
        <div class="utli-plinth-sign"><?php echo utli_logo('utli-plinth-logotype'); ?><p><?php echo esc_html(utli_design('footer_about')); ?></p><nav class="utli-plinth-shortcuts" aria-label="Liên kết nhanh"><?php echo utli_menu_links('top'); ?></nav></div>
        <div class="utli-plinth-columns"><?php echo utli_shell_foot_cols(); ?></div>
        <?php echo utli_shell_social() . utli_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo utli_shell_tabbar(array('home' => 'Trang chủ', 'compare' => 'Nguồn giá', 'odds' => 'Tỷ lệ', 'live' => 'Tỷ số'));
