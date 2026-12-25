<?php
defined('ABSPATH') || exit;
?>
<footer class="knp-tailend">
    <div class="knp-tailend-inlay">
        <?php echo knp_shell_leagues(); ?>
        <div class="knp-tailend-stacks"><?php echo knp_shell_foot_cols(); ?></div>
        <div class="knp-tailend-identity"><?php echo knp_logo('knp-tailend-logotype'); ?><p><?php echo esc_html(knp_design('footer_about')); ?></p><?php echo knp_shell_social(); ?></div>
        <?php echo knp_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo knp_shell_tabbar(array('odds' => 'Kèo', 'inplay' => 'Trong trận', 'stream' => 'Trực tiếp', 'live' => 'Tỷ số'));
