<?php
defined('ABSPATH') || exit;
?>
<footer class="tlh-floor">
    <div class="tlh-floor-inward">
        <div class="tlh-floor-emblem"><?php echo tlh_logo('tlh-floor-logotype'); ?><p><?php echo esc_html(tlh_design('footer_about')); ?></p></div>
        <div class="tlh-floor-colset"><?php echo tlh_shell_foot_cols(); ?></div>
        <?php echo tlh_shell_social() . tlh_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo tlh_shell_tabbar(array('home' => '24 giờ', 'odds' => 'Cả ngày', 'inplay' => 'Đang đá', 'fixtures' => 'Lịch'));
