<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="kbl-plinth">
    <div class="kbl-plinth-within">
        <div class="kbl-plinth-maker"><?php echo kbl_logo( 'kbl-plinth-badge' ); ?><p><?php echo esc_html( kbl_design( 'footer_about' ) ); ?></p><nav class="kbl-plinth-quick" aria-label="Liên kết nhanh"><?php echo kbl_menu_links( 'top' ); ?></nav></div>
        <div class="kbl-plinth-colset"><?php echo kbl_shell_foot_cols(); ?></div>
        <?php echo kbl_shell_social() . kbl_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo kbl_shell_tabbar( array( 'home' => 'Lúc này', 'inplay' => 'Kèo live', 'odds' => 'Theo giờ', 'live' => 'Tỷ số' ) );
