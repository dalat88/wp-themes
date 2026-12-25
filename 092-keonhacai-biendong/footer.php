<?php
defined('ABSPATH') || exit;
?>
</main>
<footer class="knbd-base">
    <div class="knbd-base-inlay">
        <div class="knbd-base-summit">
            <div class="knbd-base-maker"><?php echo knbd_logo('knbd-base-emblem'); ?><p><?php echo esc_html(knbd_design('footer_about')); ?></p></div>
            <?php echo knbd_notice('knbd-has-foot'); ?>
        </div>
        <div class="knbd-base-mesh"><?php echo knbd_shell_foot_cols(); ?></div>
        <?php echo knbd_shell_social() . knbd_shell_foot_bottom(); ?>
    </div>
</footer>
</div>
<?php echo knbd_shell_tabbar(array('home' => 'Kèo', 'odds' => 'Tỷ lệ', 'live' => 'Tỷ số', 'stream' => 'Trực tiếp')); ?>
<?php wp_footer(); ?>
</body>
</html>
