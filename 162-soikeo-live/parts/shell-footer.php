<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="sklv-bedrock">
    <div class="sklv-bedrock-inlay">
        <div class="sklv-bedrock-identity"><?php echo sklv_logo( 'sklv-bedrock-crestmark' ); ?><p><?php echo esc_html( sklv_design( 'footer_about' ) ); ?></p><nav class="sklv-bedrock-quick" aria-label="Liên kết nhanh"><?php echo sklv_menu_links( 'top' ); ?></nav></div>
        <div class="sklv-bedrock-colset"><?php echo sklv_shell_foot_cols(); ?></div>
        <?php echo sklv_shell_social() . sklv_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo sklv_shell_tabbar( array(
	'home' => 'Phiếu soi',
	'live' => 'Tỷ số',
	'odds' => 'Bảng kèo',
	'inplay' => 'Trong trận'
) );
