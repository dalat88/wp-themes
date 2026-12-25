<?php
defined('ABSPATH') || exit;
?>
<footer class="kztg-bottomline">
    <div class="kztg-bottomline-inset">
        <?php echo kztg_shell_leagues(); ?>
        <div class="kztg-bottomline-mesh">
            <div class="kztg-bottomline-emblem"><?php echo kztg_logo('kztg-bottomline-logotype'); ?><p><?php echo esc_html(kztg_design('footer_about')); ?></p><?php echo kztg_shell_social(); ?></div>
            <?php echo kztg_shell_foot_cols(); ?>
        </div>
        <?php echo kztg_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo kztg_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'results' => 'Kết quả'));
