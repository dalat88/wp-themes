<?php
defined('ABSPATH') || exit;
?>
<footer class="gokq-underside">
    <div class="gokq-underside-inset">
        <div class="gokq-underside-colset"><?php echo gokq_shell_foot_cols(); ?></div>
        <div class="gokq-underside-house"><?php echo gokq_logo('gokq-underside-emblem'); ?><p><?php echo esc_html(gokq_design('footer_about')); ?></p><?php echo gokq_shell_social(); ?></div>
        <?php echo gokq_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo gokq_shell_tabbar(array('live' => 'Tỷ số', 'lottery' => 'Xổ số', 'esports' => 'Esports', 'stream' => 'Trực tiếp'));
