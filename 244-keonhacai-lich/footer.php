<?php
defined('ABSPATH') || exit;
?>
</main>
<footer class="knli-tailend">
    <div class="knli-tailend-inlay">
        <div class="knli-tailend-apex">
            <div class="knli-tailend-sign"><?php echo knli_logo('knli-tailend-symbol'); ?><p><?php echo esc_html(knli_design('footer_about')); ?></p></div>
            <?php echo knli_notice('knli-be-foot'); ?>
        </div>
        <div class="knli-tailend-gridbox"><?php echo knli_shell_foot_cols(); ?></div>
        <?php echo knli_shell_social() . knli_shell_foot_bottom(); ?>
    </div>
</footer>
</div>
<?php echo knli_shell_tabbar(array('home' => 'Kèo', 'odds' => 'Tỷ lệ', 'live' => 'Tỷ số', 'stream' => 'Trực tiếp')); ?>
<?php wp_footer(); ?>
</body>
</html>
