<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="skra-base">
    <div class="skra-base-inlay">
        <div class="skra-base-sign"><?php echo skra_logo( 'skra-base-crestmark' ); ?><p><?php echo esc_html( skra_design( 'footer_about' ) ); ?></p><nav class="skra-base-quick" aria-label="Liên kết nhanh"><?php echo skra_menu_links( 'top' ); ?></nav></div>
        <div class="skra-base-columns"><?php echo skra_shell_foot_cols(); ?></div>
        <?php echo skra_shell_social() . skra_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo skra_shell_tabbar( array(
	'home' => 'Phiếu soi',
	'live' => 'Tỷ số',
	'odds' => 'Bảng kèo',
	'inplay' => 'Trong trận'
) );
