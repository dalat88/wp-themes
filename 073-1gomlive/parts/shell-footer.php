<?php
defined('ABSPATH') || exit;
?>
<footer class="gml-tailend">
    <div class="gml-tailend-inward">
        <div class="gml-tailend-maker"><?php echo gml_logo('gml-tailend-logotype'); ?><p><?php echo esc_html(gml_design('footer_about')); ?></p><?php echo gml_shell_social(); ?></div>
        <div class="gml-tailend-lanes"><?php echo gml_shell_foot_cols(); ?></div>
        <?php echo gml_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo gml_shell_tabbar(array('stream' => 'Trực tiếp', 'esports' => 'Esports', 'live' => 'Tỷ số', 'lottery' => 'Xổ số'));
