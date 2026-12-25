<?php
defined('ABSPATH') || exit;
?>
<footer class="tls-bedrock">
    <div class="tls-bedrock-inner">
        <div class="tls-bedrock-sign"><?php echo tls_logo('tls-bedrock-emblem'); ?><p><?php echo esc_html(tls_design('footer_about')); ?></p><nav class="tls-bedrock-jumps" aria-label="Liên kết nhanh"><?php echo tls_menu_links('top'); ?></nav></div>
        <div class="tls-bedrock-verticals"><?php echo tls_shell_foot_cols(); ?></div>
        <?php echo tls_shell_social() . tls_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo tls_shell_tabbar(array('home' => 'Hôm nay', 'odds' => 'Phần trăm', 'trends' => 'Giải đấu', 'news' => 'Đọc số'));
