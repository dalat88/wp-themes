<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="knm-underside">
    <div class="knm-underside-inlay">
        <div class="knm-underside-listrow">
            <div class="knm-underside-sign"><?php echo knm_logo( 'knm-underside-trademark' ); ?><p><?php echo esc_html( knm_design( 'footer_about' ) ); ?></p><?php echo knm_shell_social(); ?></div>
            <div class="knm-underside-lanes"><?php echo knm_shell_foot_cols(); ?></div>
        </div>
        <?php echo knm_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo knm_shell_tabbar( array( 'home' => 'Năm trận', 'odds' => 'Kèo', 'inplay' => 'Đang đá', 'live' => 'Tỷ số' ) );
