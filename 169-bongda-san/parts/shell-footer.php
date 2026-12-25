<?php
defined('ABSPATH') || exit;
?>
<footer class="bzsa-bottomline">
    <div class="bzsa-bottomline-inbox">
        <?php echo bzsa_shell_leagues(); ?>
        <div class="bzsa-bottomline-layout">
            <div class="bzsa-bottomline-house"><?php echo bzsa_logo('bzsa-bottomline-badge'); ?><p><?php echo esc_html(bzsa_design('footer_about')); ?></p><?php echo bzsa_shell_social(); ?></div>
            <?php echo bzsa_shell_foot_cols(); ?>
        </div>
        <?php echo bzsa_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo bzsa_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'odds' => 'Kèo'));
