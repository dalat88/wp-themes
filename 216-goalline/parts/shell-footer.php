<?php
defined('ABSPATH') || exit;
?>
<footer class="gl-bottomline">
    <div class="gl-bottomline-within">
        <div class="gl-bottomline-house"><?php echo gl_logo('gl-bottomline-badge'); ?><p><?php echo esc_html(gl_design('footer_about')); ?></p></div>
        <?php echo gl_shell_social(); ?>
        <div class="gl-bottomline-mesh"><?php echo gl_shell_foot_cols(); ?></div>
        <?php echo gl_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo gl_shell_tabbar(array('home' => 'Trang chủ', 'fixtures' => 'Lịch', 'standings' => 'BXH', 'stream' => 'Trực tiếp'));
