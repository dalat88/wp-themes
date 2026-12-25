<?php
defined( 'ABSPATH' ) || exit;
?>
<div class="tln-beam"><div class="tln-beam-within"><time datetime="<?php echo esc_attr( tln_today( 'Y-m-d' ) ); ?>"><?php echo esc_html( tln_date_label( tln_today() ) ); ?></time><nav aria-label="Liên kết nhanh"><?php echo tln_menu_links( 'top' ); ?></nav></div></div>
<header class="tln-high"><div class="tln-high-within"><?php echo tln_shell_toggle() . tln_logo( 'tln-high-logotype' ) . tln_shell_nav() . tln_shell_find() . tln_shell_tools(); ?></div></header>
<?php
echo tln_shell_rail();
