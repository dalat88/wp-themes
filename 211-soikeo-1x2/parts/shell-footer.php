<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="skmw-basement">
    <div class="skmw-basement-inner">
        <div class="skmw-basement-house"><?php echo skmw_logo( 'skmw-basement-symbol' ); ?><p><?php echo esc_html( skmw_design( 'footer_about' ) ); ?></p><nav class="skmw-basement-quick" aria-label="Liên kết nhanh"><?php echo skmw_menu_links( 'top' ); ?></nav></div>
        <div class="skmw-basement-verticals"><?php echo skmw_shell_foot_cols(); ?></div>
        <?php echo skmw_shell_social() . skmw_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo skmw_shell_tabbar( array(
	'home' => 'Phiếu soi',
	'live' => 'Tỷ số',
	'odds' => 'Bảng kèo',
	'inplay' => 'Trong trận'
) );
