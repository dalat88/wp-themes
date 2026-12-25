<?php
defined('ABSPATH') || exit;
?>
<footer class="bdtv-bedrock">
    <div class="bdtv-bedrock-inner">
        <?php echo bdtv_shell_leagues(); ?>
        <div class="bdtv-bedrock-mesh">
            <div class="bdtv-bedrock-house"><?php echo bdtv_logo('bdtv-bedrock-symbol'); ?><p><?php echo esc_html(bdtv_design('footer_about')); ?></p><?php echo bdtv_shell_social(); ?></div>
            <?php echo bdtv_shell_foot_cols(); ?>
        </div>
        <?php echo bdtv_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo bdtv_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'odds' => 'Kèo'));
