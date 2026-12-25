<?php
defined('ABSPATH') || exit;
?>
<footer class="bdtn-basement">
    <div class="bdtn-basement-inward">
        <?php echo bdtn_shell_leagues(); ?>
        <div class="bdtn-basement-gridbox">
            <div class="bdtn-basement-identity"><?php echo bdtn_logo('bdtn-basement-crestmark'); ?><p><?php echo esc_html(bdtn_design('footer_about')); ?></p><?php echo bdtn_shell_social(); ?></div>
            <?php echo bdtn_shell_foot_cols(); ?>
        </div>
        <?php echo bdtn_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo bdtn_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'odds' => 'Kèo'));
