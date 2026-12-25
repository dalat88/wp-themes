<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="skgd-sole">
    <div class="skgd-sole-within">
        <div class="skgd-sole-house"><?php echo skgd_logo( 'skgd-sole-symbol' ); ?><p><?php echo esc_html( skgd_design( 'footer_about' ) ); ?></p><nav class="skgd-sole-quick" aria-label="Liên kết nhanh"><?php echo skgd_menu_links( 'top' ); ?></nav></div>
        <div class="skgd-sole-colset"><?php echo skgd_shell_foot_cols(); ?></div>
        <?php echo skgd_shell_social() . skgd_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo skgd_shell_tabbar( array(
	'home' => 'Phiếu soi',
	'live' => 'Tỷ số',
	'odds' => 'Bảng kèo',
	'inplay' => 'Trong trận'
) );
