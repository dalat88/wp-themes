<?php
defined('ABSPATH') || exit;
?>
<footer class="ncu-bedrock">
    <div class="ncu-bedrock-inset">
        <div class="ncu-bedrock-house"><?php echo ncu_logo('ncu-bedrock-logotype'); ?><p><?php echo esc_html(ncu_design('footer_about')); ?></p><nav class="ncu-bedrock-refs" aria-label="Liên kết nhanh"><?php echo ncu_menu_links('top'); ?></nav></div>
        <div class="ncu-bedrock-colset"><?php echo ncu_shell_foot_cols(); ?></div>
        <?php echo ncu_shell_social() . ncu_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo ncu_shell_tabbar(array('home' => 'Tiêu chí', 'compare' => 'Nguồn giá', 'odds' => 'Tỷ lệ', 'news' => 'Cẩm nang'));
