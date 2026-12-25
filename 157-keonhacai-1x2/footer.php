<?php
defined('ABSPATH') || exit;
?>
</main>
<footer class="knmw-ending">
    <div class="knmw-ending-inset">
        <div class="knmw-ending-upper">
            <div class="knmw-ending-identity"><?php echo knmw_logo('knmw-ending-emblem'); ?><p><?php echo esc_html(knmw_design('footer_about')); ?></p></div>
            <?php echo knmw_notice('knmw-so-foot'); ?>
        </div>
        <div class="knmw-ending-layout"><?php echo knmw_shell_foot_cols(); ?></div>
        <?php echo knmw_shell_social() . knmw_shell_foot_bottom(); ?>
    </div>
</footer>
</div>
<?php echo knmw_shell_tabbar(array('home' => 'Kèo', 'odds' => 'Tỷ lệ', 'live' => 'Tỷ số', 'stream' => 'Trực tiếp')); ?>
<?php wp_footer(); ?>
</body>
</html>
