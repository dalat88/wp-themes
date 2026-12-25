<?php
defined('ABSPATH') || exit;
?>
<footer class="tlp-bedrock">
    <div class="tlp-bedrock-inset">
        <div class="tlp-bedrock-tier">
            <div class="tlp-bedrock-identity"><?php echo tlp_logo('tlp-bedrock-symbol'); ?><p><?php echo esc_html(tlp_design('footer_about')); ?></p><?php echo tlp_shell_social(); ?></div>
            <div class="tlp-bedrock-columns"><?php echo tlp_shell_foot_cols(); ?></div>
        </div>
        <?php echo tlp_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo tlp_shell_tabbar(array('odds' => 'Bảng', 'inplay' => 'Trực tuyến', 'moves' => 'Biến động', 'live' => 'Tỷ số'));
