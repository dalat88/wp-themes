<?php
defined('ABSPATH') || exit;
?>
</main>
<footer class="knkq-base">
    <div class="knkq-base-within">
        <div class="knkq-base-apex">
            <div class="knkq-base-identity"><?php echo knkq_logo('knkq-base-logotype'); ?><p><?php echo esc_html(knkq_design('footer_about')); ?></p></div>
            <?php echo knkq_notice('knkq-by-foot'); ?>
        </div>
        <div class="knkq-base-lattice"><?php echo knkq_shell_foot_cols(); ?></div>
        <?php echo knkq_shell_social() . knkq_shell_foot_bottom(); ?>
    </div>
</footer>
</div>
<?php echo knkq_shell_tabbar(array('home' => 'Kèo', 'odds' => 'Tỷ lệ', 'live' => 'Tỷ số', 'stream' => 'Trực tiếp')); ?>
<?php wp_footer(); ?>
</body>
</html>
