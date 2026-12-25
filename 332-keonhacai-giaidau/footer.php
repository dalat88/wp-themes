<?php
defined('ABSPATH') || exit;
?>
</main>
<footer class="kngd-floor">
    <div class="kngd-floor-inbox">
        <div class="kngd-floor-apex">
            <div class="kngd-floor-identity"><?php echo kngd_logo('kngd-floor-symbol'); ?><p><?php echo esc_html(kngd_design('footer_about')); ?></p></div>
            <?php echo kngd_notice('kngd-so-foot'); ?>
        </div>
        <div class="kngd-floor-gridbox"><?php echo kngd_shell_foot_cols(); ?></div>
        <?php echo kngd_shell_social() . kngd_shell_foot_bottom(); ?>
    </div>
</footer>
</div>
<?php echo kngd_shell_tabbar(array('home' => 'Kèo', 'odds' => 'Tỷ lệ', 'live' => 'Tỷ số', 'stream' => 'Trực tiếp')); ?>
<?php wp_footer(); ?>
</body>
</html>
