<?php
defined('ABSPATH') || exit;
?>
<footer class="utou-bedrock">
    <div class="utou-bedrock-inbox">
        <div class="utou-bedrock-emblem"><?php echo utou_logo('utou-bedrock-trademark'); ?><p><?php echo esc_html(utou_design('footer_about')); ?></p><nav class="utou-bedrock-refs" aria-label="Liên kết nhanh"><?php echo utou_menu_links('top'); ?></nav></div>
        <div class="utou-bedrock-verticals"><?php echo utou_shell_foot_cols(); ?></div>
        <?php echo utou_shell_social() . utou_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo utou_shell_tabbar(array('home' => 'Trang chủ', 'compare' => 'Nguồn giá', 'odds' => 'Tỷ lệ', 'live' => 'Tỷ số'));
