<?php
defined('ABSPATH') || exit;
?>
</main>
<footer class="knah-ending">
    <div class="knah-ending-inlay">
        <div class="knah-ending-high">
            <div class="knah-ending-identity"><?php echo knah_logo('knah-ending-emblem'); ?><p><?php echo esc_html(knah_design('footer_about')); ?></p></div>
            <?php echo knah_notice('knah-st-foot'); ?>
        </div>
        <div class="knah-ending-matrix"><?php echo knah_shell_foot_cols(); ?></div>
        <?php echo knah_shell_social() . knah_shell_foot_bottom(); ?>
    </div>
</footer>
</div>
<?php echo knah_shell_tabbar(array('home' => 'Kèo', 'odds' => 'Tỷ lệ', 'live' => 'Tỷ số', 'stream' => 'Trực tiếp')); ?>
<?php wp_footer(); ?>
</body>
</html>
