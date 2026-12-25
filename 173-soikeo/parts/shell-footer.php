<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="skb-tailend">
    <div class="skb-tailend-inset">
        <div class="skb-tailend-maker"><?php echo skb_logo( 'skb-tailend-emblem' ); ?><p><?php echo esc_html( skb_design( 'footer_about' ) ); ?></p><nav class="skb-tailend-quick" aria-label="Liên kết nhanh"><?php echo skb_menu_links( 'top' ); ?></nav></div>
        <div class="skb-tailend-verticals"><?php echo skb_shell_foot_cols(); ?></div>
        <?php echo skb_shell_social() . skb_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo skb_shell_tabbar( array(
	'home' => 'Phiếu soi',
	'news' => 'Bài soi',
	'odds' => 'Bảng kèo',
	'inplay' => 'Trong trận'
) );
