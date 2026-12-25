<?php
defined('ABSPATH') || exit;
?>
</main>
<footer class="knlv-tailend">
    <div class="knlv-tailend-inner">
        <div class="knlv-tailend-apex">
            <div class="knlv-tailend-sign"><?php echo knlv_logo('knlv-tailend-symbol'); ?><p><?php echo esc_html(knlv_design('footer_about')); ?></p></div>
            <?php echo knlv_notice('knlv-so-foot'); ?>
        </div>
        <div class="knlv-tailend-gridbox"><?php echo knlv_shell_foot_cols(); ?></div>
        <?php echo knlv_shell_social() . knlv_shell_foot_bottom(); ?>
    </div>
</footer>
</div>
<?php echo knlv_shell_tabbar(array('home' => 'Kèo', 'odds' => 'Tỷ lệ', 'live' => 'Tỷ số', 'stream' => 'Trực tiếp')); ?>
<?php wp_footer(); ?>
</body>
</html>
