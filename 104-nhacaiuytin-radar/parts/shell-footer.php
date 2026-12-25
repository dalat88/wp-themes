<?php
defined('ABSPATH') || exit;
?>
<footer class="utra-ending">
    <div class="utra-ending-inner">
        <div class="utra-ending-sign"><?php echo utra_logo('utra-ending-trademark'); ?><p><?php echo esc_html(utra_design('footer_about')); ?></p><nav class="utra-ending-jumps" aria-label="Liên kết nhanh"><?php echo utra_menu_links('top'); ?></nav></div>
        <div class="utra-ending-colset"><?php echo utra_shell_foot_cols(); ?></div>
        <?php echo utra_shell_social() . utra_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo utra_shell_tabbar(array('home' => 'Trang chủ', 'compare' => 'Nguồn giá', 'odds' => 'Tỷ lệ', 'live' => 'Tỷ số'));
