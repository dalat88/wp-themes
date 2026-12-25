<?php
defined('ABSPATH') || exit;
?>
<footer class="ncb-ground">
    <div class="ncb-ground-inset">
        <div class="ncb-ground-record">
            <div class="ncb-ground-maker"><?php echo ncb_logo('ncb-ground-trademark'); ?><p><?php echo esc_html(ncb_design('footer_about')); ?></p><?php echo ncb_shell_social(); ?></div>
            <div class="ncb-ground-pillars"><?php echo ncb_shell_foot_cols(); ?></div>
        </div>
        <?php echo ncb_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo ncb_shell_tabbar(array('home' => 'Trang bìa', 'news' => 'Bài viết', 'odds' => 'Bảng giá', 'live' => 'Tỷ số'));
