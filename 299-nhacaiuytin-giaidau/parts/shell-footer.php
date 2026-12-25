<?php
defined('ABSPATH') || exit;
?>
<footer class="utgd-ending">
    <div class="utgd-ending-inbox">
        <div class="utgd-ending-maker"><?php echo utgd_logo('utgd-ending-emblem'); ?><p><?php echo esc_html(utgd_design('footer_about')); ?></p><nav class="utgd-ending-refs" aria-label="Liên kết nhanh"><?php echo utgd_menu_links('top'); ?></nav></div>
        <div class="utgd-ending-colset"><?php echo utgd_shell_foot_cols(); ?></div>
        <?php echo utgd_shell_social() . utgd_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo utgd_shell_tabbar(array('home' => 'Trang chủ', 'compare' => 'Nguồn giá', 'odds' => 'Tỷ lệ', 'live' => 'Tỷ số'));
