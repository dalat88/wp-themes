<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="skvd-basement">
    <div class="skvd-basement-inlay">
        <div class="skvd-basement-house"><?php echo skvd_logo( 'skvd-basement-badge' ); ?><p><?php echo esc_html( skvd_design( 'footer_about' ) ); ?></p><nav class="skvd-basement-quick" aria-label="Liên kết nhanh"><?php echo skvd_menu_links( 'top' ); ?></nav></div>
        <div class="skvd-basement-columns"><?php echo skvd_shell_foot_cols(); ?></div>
        <?php echo skvd_shell_social() . skvd_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo skvd_shell_tabbar( array(
	'home' => 'Phiếu soi',
	'live' => 'Tỷ số',
	'odds' => 'Bảng kèo',
	'inplay' => 'Trong trận'
) );
