<?php
defined('ABSPATH') || exit;
?>
<footer class="gost-plinth">
    <div class="gost-plinth-inlay">
        <div class="gost-plinth-columns"><?php echo gost_shell_foot_cols(); ?></div>
        <div class="gost-plinth-identity"><?php echo gost_logo('gost-plinth-crestmark'); ?><p><?php echo esc_html(gost_design('footer_about')); ?></p><?php echo gost_shell_social(); ?></div>
        <?php echo gost_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo gost_shell_tabbar(array('live' => 'Tỷ số', 'lottery' => 'Xổ số', 'esports' => 'Esports', 'stream' => 'Trực tiếp'));
