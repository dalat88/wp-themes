<?php
defined('ABSPATH') || exit;
?>
<footer class="kzcn-tailend">
    <div class="kzcn-tailend-inset">
        <?php echo kzcn_shell_leagues(); ?>
        <div class="kzcn-tailend-mesh">
            <div class="kzcn-tailend-house"><?php echo kzcn_logo('kzcn-tailend-emblem'); ?><p><?php echo esc_html(kzcn_design('footer_about')); ?></p><?php echo kzcn_shell_social(); ?></div>
            <?php echo kzcn_shell_foot_cols(); ?>
        </div>
        <?php echo kzcn_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo kzcn_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'results' => 'Kết quả'));
