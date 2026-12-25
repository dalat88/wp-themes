<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="skpr-ending">
    <div class="skpr-ending-inlay">
        <div class="skpr-ending-emblem"><?php echo skpr_logo( 'skpr-ending-logotype' ); ?><p><?php echo esc_html( skpr_design( 'footer_about' ) ); ?></p><nav class="skpr-ending-quick" aria-label="Liên kết nhanh"><?php echo skpr_menu_links( 'top' ); ?></nav></div>
        <div class="skpr-ending-verticals"><?php echo skpr_shell_foot_cols(); ?></div>
        <?php echo skpr_shell_social() . skpr_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo skpr_shell_tabbar( array(
	'home' => 'Phiếu soi',
	'live' => 'Tỷ số',
	'odds' => 'Bảng kèo',
	'inplay' => 'Trong trận'
) );
