<?php
defined('ABSPATH') || exit;
?>
<footer class="utbi-bottomline">
    <div class="utbi-bottomline-inlay">
        <div class="utbi-bottomline-identity"><?php echo utbi_logo('utbi-bottomline-crestmark'); ?><p><?php echo esc_html(utbi_design('footer_about')); ?></p><nav class="utbi-bottomline-anchors" aria-label="Liên kết nhanh"><?php echo utbi_menu_links('top'); ?></nav></div>
        <div class="utbi-bottomline-stacks"><?php echo utbi_shell_foot_cols(); ?></div>
        <?php echo utbi_shell_social() . utbi_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo utbi_shell_tabbar(array('home' => 'Trang chủ', 'compare' => 'Nguồn giá', 'odds' => 'Tỷ lệ', 'live' => 'Tỷ số'));
