<?php
defined('ABSPATH') || exit;
?>
<footer class="bzvi-bedrock">
    <div class="bzvi-bedrock-inlay">
        <?php echo bzvi_shell_leagues(); ?>
        <div class="bzvi-bedrock-lattice">
            <div class="bzvi-bedrock-identity"><?php echo bzvi_logo('bzvi-bedrock-crestmark'); ?><p><?php echo esc_html(bzvi_design('footer_about')); ?></p><?php echo bzvi_shell_social(); ?></div>
            <?php echo bzvi_shell_foot_cols(); ?>
        </div>
        <?php echo bzvi_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo bzvi_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'odds' => 'Kèo'));
