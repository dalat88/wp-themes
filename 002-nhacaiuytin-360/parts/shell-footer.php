<?php
defined('ABSPATH') || exit;
?>
<footer class="utts-plinth">
    <div class="utts-plinth-inbox">
        <div class="utts-plinth-emblem"><?php echo utts_logo('utts-plinth-trademark'); ?><p><?php echo esc_html(utts_design('footer_about')); ?></p><nav class="utts-plinth-jumps" aria-label="Liên kết nhanh"><?php echo utts_menu_links('top'); ?></nav></div>
        <div class="utts-plinth-columns"><?php echo utts_shell_foot_cols(); ?></div>
        <?php echo utts_shell_social() . utts_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo utts_shell_tabbar(array('home' => 'Trang chủ', 'compare' => 'Nguồn giá', 'odds' => 'Tỷ lệ', 'live' => 'Tỷ số'));
