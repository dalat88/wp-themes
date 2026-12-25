<?php
defined('ABSPATH') || exit;
?>
</main>
<footer class="knc-closing">
    <div class="knc-closing-inbox">
        <div class="knc-closing-summit">
            <div class="knc-closing-emblem"><?php echo knc_logo('knc-closing-logotype'); ?><p><?php echo esc_html(knc_design('footer_about')); ?></p></div>
            <?php echo knc_notice('knc-may-foot'); ?>
        </div>
        <div class="knc-closing-mosaic"><?php echo knc_shell_foot_cols(); ?></div>
        <?php echo knc_shell_social() . knc_shell_foot_bottom(); ?>
    </div>
</footer>
</div>
<?php echo knc_shell_tabbar(array('home' => 'Kèo', 'odds' => 'Tỷ lệ', 'live' => 'Tỷ số', 'stream' => 'Trực tiếp')); ?>
<?php wp_footer(); ?>
</body>
</html>
