<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="kna-plinth">
    <div class="kna-plinth-inner">
        <div class="kna-plinth-tier">
            <div class="kna-plinth-sign"><?php echo kna_logo( 'kna-plinth-crestmark' ); ?><p><?php echo esc_html( kna_design( 'footer_about' ) ); ?></p><nav class="kna-plinth-quick" aria-label="Liên kết nhanh"><?php echo kna_menu_links( 'top' ); ?></nav><?php echo kna_shell_social(); ?></div>
            <div class="kna-plinth-pillars"><?php echo kna_shell_foot_cols(); ?></div>
        </div>
        <?php echo kna_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo kna_shell_tabbar( array( 'home' => 'Năm giải', 'odds' => 'Kèo', 'standings' => 'BXH', 'live' => 'Tỷ số' ) );
