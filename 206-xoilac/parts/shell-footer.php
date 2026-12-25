<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="xlc-sole">
    <div class="xlc-sole-inbox">
        <div class="xlc-sole-lineitem">
            <div class="xlc-sole-maker"><?php echo xlc_logo( 'xlc-sole-symbol' ); ?><p><?php echo esc_html( xlc_design( 'footer_about' ) ); ?></p><?php echo xlc_shell_social(); ?></div>
            <div class="xlc-sole-colset"><?php echo xlc_shell_foot_cols(); ?></div>
        </div>
        <?php echo xlc_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo xlc_shell_tabbar( array( 'home' => 'Sân đấu', 'stream' => 'Xem', 'fixtures' => 'Lịch', 'live' => 'Tỷ số' ) );
