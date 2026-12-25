<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="skts-ending">
    <div class="skts-ending-inner">
        <div class="skts-ending-maker"><?php echo skts_logo( 'skts-ending-symbol' ); ?><p><?php echo esc_html( skts_design( 'footer_about' ) ); ?></p><nav class="skts-ending-quick" aria-label="Liên kết nhanh"><?php echo skts_menu_links( 'top' ); ?></nav></div>
        <div class="skts-ending-colset"><?php echo skts_shell_foot_cols(); ?></div>
        <?php echo skts_shell_social() . skts_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo skts_shell_tabbar( array(
	'home' => 'Phiếu soi',
	'live' => 'Tỷ số',
	'odds' => 'Bảng kèo',
	'inplay' => 'Trong trận'
) );
