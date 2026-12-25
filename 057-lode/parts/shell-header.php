<?php
defined( 'ABSPATH' ) || exit;
?>
<header class="lde-apex"><div class="lde-apex-inlay"><?php echo lde_shell_toggle() . lde_logo( 'lde-apex-emblem' ) . lde_shell_find() . lde_shell_tools(); ?></div><div class="lde-navline"><div class="lde-navline-inlay"><?php echo lde_shell_nav(); ?><nav class="lde-navline-rest" aria-label="Liên kết nhanh"><?php echo lde_menu_links( 'top' ); ?></nav></div></div></header>
<?php
echo lde_shell_rail();
