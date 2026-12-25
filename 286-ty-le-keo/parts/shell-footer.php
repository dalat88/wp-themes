<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="tyl-plinth">
    <div class="tyl-plinth-within">
        <div class="tyl-plinth-tier">
            <div class="tyl-plinth-identity"><?php echo tyl_logo( 'tyl-plinth-badge' ); ?><p><?php echo esc_html( tyl_design( 'footer_about' ) ); ?></p><nav class="tyl-plinth-quick" aria-label="Liên kết nhanh"><?php echo tyl_menu_links( 'top' ); ?></nav><?php echo tyl_shell_social(); ?></div>
            <div class="tyl-plinth-verticals"><?php echo tyl_shell_foot_cols(); ?></div>
        </div>
        <?php echo tyl_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo tyl_shell_tabbar( array( 'home' => 'Bảng', 'inplay' => 'Live', 'odds' => 'Ngày', 'live' => 'Trận' ) );
