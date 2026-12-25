<?php
defined('ABSPATH') || exit;
?>
<footer class="tlk-bottomline">
    <div class="tlk-bottomline-inner">
        <div class="tlk-bottomline-house"><?php echo tlk_logo('tlk-bottomline-crestmark'); ?><p><?php echo esc_html(tlk_design('footer_about')); ?></p><?php echo tlk_shell_social(); ?></div>
        <div class="tlk-bottomline-lanes"><?php echo tlk_shell_foot_cols(); ?></div>
        <?php echo tlk_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo tlk_shell_tabbar(array('odds' => 'Tỷ lệ kèo', 'inplay' => 'Đang đá', 'extra' => 'Hiệp 1', 'live' => 'Tỷ số'));
