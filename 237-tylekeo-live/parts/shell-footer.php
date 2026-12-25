<?php
defined('ABSPATH') || exit;
?>
<footer class="tll-sole">
    <div class="tll-sole-inward">
        <div class="tll-sole-record">
            <div class="tll-sole-sign"><?php echo tll_logo('tll-sole-trademark'); ?><p><?php echo esc_html(tll_design('footer_about')); ?></p><?php echo tll_shell_social(); ?></div>
            <?php echo tll_shell_foot_cols(); ?>
        </div>
        <?php echo tll_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo tll_shell_tabbar(array('inplay' => 'Kèo live', 'odds' => 'Bảng kèo', 'moves' => 'Biến động', 'stream' => 'Xem'));
