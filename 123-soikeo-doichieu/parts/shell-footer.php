<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="skdc-sole">
    <div class="skdc-sole-inward">
        <div class="skdc-sole-house"><?php echo skdc_logo( 'skdc-sole-logotype' ); ?><p><?php echo esc_html( skdc_design( 'footer_about' ) ); ?></p><nav class="skdc-sole-quick" aria-label="Liên kết nhanh"><?php echo skdc_menu_links( 'top' ); ?></nav></div>
        <div class="skdc-sole-columns"><?php echo skdc_shell_foot_cols(); ?></div>
        <?php echo skdc_shell_social() . skdc_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo skdc_shell_tabbar( array(
	'home' => 'Phiếu soi',
	'live' => 'Tỷ số',
	'odds' => 'Bảng kèo',
	'inplay' => 'Trong trận'
) );
