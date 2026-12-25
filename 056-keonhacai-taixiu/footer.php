<?php
defined('ABSPATH') || exit;
?>
</main>
<footer class="knou-base">
    <div class="knou-base-inset">
        <div class="knou-base-summit">
            <div class="knou-base-sign"><?php echo knou_logo('knou-base-logotype'); ?><p><?php echo esc_html(knou_design('footer_about')); ?></p></div>
            <?php echo knou_notice('knou-at-foot'); ?>
        </div>
        <div class="knou-base-mesh"><?php echo knou_shell_foot_cols(); ?></div>
        <?php echo knou_shell_social() . knou_shell_foot_bottom(); ?>
    </div>
</footer>
</div>
<?php echo knou_shell_tabbar(array('home' => 'Kèo', 'odds' => 'Tỷ lệ', 'live' => 'Tỷ số', 'stream' => 'Trực tiếp')); ?>
<?php wp_footer(); ?>
</body>
</html>
