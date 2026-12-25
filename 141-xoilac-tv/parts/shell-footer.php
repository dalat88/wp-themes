<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="xlt-tailend">
    <div class="xlt-tailend-within">
        <div class="xlt-tailend-record">
            <div class="xlt-tailend-house"><?php echo xlt_logo( 'xlt-tailend-emblem' ); ?><p><?php echo esc_html( xlt_design( 'footer_about' ) ); ?></p><?php echo xlt_shell_social(); ?></div>
            <div class="xlt-tailend-colset"><?php echo xlt_shell_foot_cols(); ?></div>
        </div>
        <?php echo xlt_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo xlt_shell_tabbar( array( 'home' => 'Chương trình', 'stream' => 'Kênh', 'videos' => 'Xem lại', 'live' => 'Tỷ số' ) );
