<?php
defined('ABSPATH') || exit;
?>
</main>
<footer class="knts-tailend">
    <div class="knts-tailend-inward">
        <div class="knts-tailend-high">
            <div class="knts-tailend-emblem"><?php echo knts_logo('knts-tailend-logotype'); ?><p><?php echo esc_html(knts_design('footer_about')); ?></p></div>
            <?php echo knts_notice('knts-at-foot'); ?>
        </div>
        <div class="knts-tailend-mesh"><?php echo knts_shell_foot_cols(); ?></div>
        <?php echo knts_shell_social() . knts_shell_foot_bottom(); ?>
    </div>
</footer>
</div>
<?php echo knts_shell_tabbar(array('home' => 'Kèo', 'odds' => 'Tỷ lệ', 'live' => 'Tỷ số', 'stream' => 'Trực tiếp')); ?>
<?php wp_footer(); ?>
</body>
</html>
