<?php
defined('ABSPATH') || exit;
?>
<footer class="bdli-underside">
    <div class="bdli-underside-inset">
        <?php echo bdli_shell_leagues(); ?>
        <div class="bdli-underside-gridbox">
            <div class="bdli-underside-maker"><?php echo bdli_logo('bdli-underside-trademark'); ?><p><?php echo esc_html(bdli_design('footer_about')); ?></p><?php echo bdli_shell_social(); ?></div>
            <?php echo bdli_shell_foot_cols(); ?>
        </div>
        <?php echo bdli_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo bdli_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'odds' => 'Kèo'));
