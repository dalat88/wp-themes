<?php
defined('ABSPATH') || exit;
?>
<footer class="bzba-bottomline">
    <div class="bzba-bottomline-within">
        <?php echo bzba_shell_leagues(); ?>
        <div class="bzba-bottomline-mesh">
            <div class="bzba-bottomline-emblem"><?php echo bzba_logo('bzba-bottomline-crestmark'); ?><p><?php echo esc_html(bzba_design('footer_about')); ?></p><?php echo bzba_shell_social(); ?></div>
            <?php echo bzba_shell_foot_cols(); ?>
        </div>
        <?php echo bzba_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo bzba_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'odds' => 'Kèo'));
