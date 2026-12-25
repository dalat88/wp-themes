<?php
defined('ABSPATH') || exit;
?>
</main>
<footer class="knpr-ground">
    <div class="knpr-ground-inset">
        <div class="knpr-ground-apex">
            <div class="knpr-ground-house"><?php echo knpr_logo('knpr-ground-symbol'); ?><p><?php echo esc_html(knpr_design('footer_about')); ?></p></div>
            <?php echo knpr_notice('knpr-st-foot'); ?>
        </div>
        <div class="knpr-ground-lattice"><?php echo knpr_shell_foot_cols(); ?></div>
        <?php echo knpr_shell_social() . knpr_shell_foot_bottom(); ?>
    </div>
</footer>
</div>
<?php echo knpr_shell_tabbar(array('home' => 'Kèo', 'odds' => 'Tỷ lệ', 'live' => 'Tỷ số', 'stream' => 'Trực tiếp')); ?>
<?php wp_footer(); ?>
</body>
</html>
