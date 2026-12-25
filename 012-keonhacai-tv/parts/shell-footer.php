<?php
defined('ABSPATH') || exit;
?>
<footer class="knt-underside">
    <div class="knt-underside-inner">
        <div class="knt-underside-tier">
            <div class="knt-underside-maker"><?php echo knt_logo('knt-underside-trademark'); ?><p><?php echo esc_html(knt_design('footer_about')); ?></p><?php echo knt_shell_social(); ?></div>
            <div class="knt-underside-colset"><?php echo knt_shell_foot_cols(); ?></div>
        </div>
        <?php echo knt_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo knt_shell_tabbar(array('stream' => 'Xem', 'fixtures' => 'Lịch', 'odds' => 'Kèo', 'live' => 'Tỉ số'));
