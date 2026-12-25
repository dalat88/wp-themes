<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="skkq-floor">
    <div class="skkq-floor-inner">
        <div class="skkq-floor-house"><?php echo skkq_logo( 'skkq-floor-crestmark' ); ?><p><?php echo esc_html( skkq_design( 'footer_about' ) ); ?></p><nav class="skkq-floor-quick" aria-label="Liên kết nhanh"><?php echo skkq_menu_links( 'top' ); ?></nav></div>
        <div class="skkq-floor-pillars"><?php echo skkq_shell_foot_cols(); ?></div>
        <?php echo skkq_shell_social() . skkq_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo skkq_shell_tabbar( array(
	'home' => 'Phiếu soi',
	'live' => 'Tỷ số',
	'odds' => 'Bảng kèo',
	'inplay' => 'Trong trận'
) );
