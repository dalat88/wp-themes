<?php
defined( 'ABSPATH' ) || exit;
?>
<div class="tsh-sash"><div class="tsh-sash-within"><time datetime="<?php echo esc_attr( tsh_today( 'Y-m-d' ) ); ?>"><?php echo esc_html( tsh_date_label( tsh_today() ) ); ?></time><nav aria-label="Liên kết nhanh"><?php echo tsh_menu_links( 'top' ); ?></nav></div></div>
<header class="tsh-apex"><div class="tsh-apex-within"><?php echo tsh_shell_toggle() . tsh_logo( 'tsh-apex-badge' ) . tsh_shell_nav() . tsh_shell_find() . tsh_shell_tools(); ?></div></header>
<?php
echo tsh_shell_rail();
