<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="bds-base">
    <div class="bds-base-inward">
        <div class="bds-base-record">
            <div class="bds-base-emblem"><?php echo bds_logo( 'bds-base-trademark' ); ?><p><?php echo esc_html( bds_design( 'footer_about' ) ); ?></p><?php echo bds_shell_social(); ?></div>
            <div class="bds-base-lanes"><?php echo bds_shell_foot_cols(); ?></div>
        </div>
        <?php echo bds_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo bds_shell_tabbar( array( 'home' => 'Tổng quan', 'trends' => 'Thống kê', 'live' => 'Tỷ số', 'standings' => 'BXH' ) );
