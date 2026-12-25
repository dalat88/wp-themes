<?php
defined('ABSPATH') || exit;
?>
<footer class="bdkq-ground">
    <div class="bdkq-ground-inbox">
        <?php echo bdkq_shell_leagues(); ?>
        <div class="bdkq-ground-matrix">
            <div class="bdkq-ground-maker"><?php echo bdkq_logo('bdkq-ground-symbol'); ?><p><?php echo esc_html(bdkq_design('footer_about')); ?></p><?php echo bdkq_shell_social(); ?></div>
            <?php echo bdkq_shell_foot_cols(); ?>
        </div>
        <?php echo bdkq_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo bdkq_shell_tabbar(array('home' => 'Trang chủ', 'live' => 'Tỷ số', 'fixtures' => 'Lịch', 'odds' => 'Kèo'));
