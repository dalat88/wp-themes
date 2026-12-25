<?php
defined( 'ABSPATH' ) || exit;
?>
<header class="tnu-apex"><div class="tnu-apex-inset"><?php echo tnu_shell_toggle() . tnu_logo( 'tnu-apex-logotype' ) . tnu_shell_find() . tnu_shell_tools(); ?></div><div class="tnu-menuline"><div class="tnu-menuline-inset"><?php echo tnu_shell_nav(); ?><nav class="tnu-menuline-showall" aria-label="Liên kết nhanh"><?php echo tnu_menu_links( 'top' ); ?></nav></div></div></header>
<?php
echo tnu_shell_rail();
