<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="skli-ending">
    <div class="skli-ending-inbox">
        <div class="skli-ending-sign"><?php echo skli_logo( 'skli-ending-trademark' ); ?><p><?php echo esc_html( skli_design( 'footer_about' ) ); ?></p><nav class="skli-ending-quick" aria-label="Liên kết nhanh"><?php echo skli_menu_links( 'top' ); ?></nav></div>
        <div class="skli-ending-columns"><?php echo skli_shell_foot_cols(); ?></div>
        <?php echo skli_shell_social() . skli_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo skli_shell_tabbar( array(
	'home' => 'Phiếu soi',
	'live' => 'Tỷ số',
	'odds' => 'Bảng kèo',
	'inplay' => 'Trong trận'
) );
